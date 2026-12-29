#!/usr/bin/env python3
"""Functional checks against a disposable local instance; Python standard library only.

Never point this test at the public demo: it creates/updates/deletes test records.
Start with a fresh database and the supplied seed data.
"""
import http.cookiejar
import json
import os
import re
import sys
import urllib.error
import urllib.parse
import urllib.request
import uuid
from html.parser import HTMLParser
from pathlib import Path

BASE = os.environ.get('TEST_BASE_URL', 'http://127.0.0.1:8181').rstrip('/')
if urllib.parse.urlparse(BASE).hostname not in {'127.0.0.1', 'localhost', '::1'}:
    sys.exit('This modifying suite only runs against localhost.')
PASSWORD = '123456a@A'
RESULTS = []


def check(name, condition):
    RESULTS.append({'case': name, 'pass': bool(condition)})
    print(('PASS ' if condition else 'FAIL ') + name, flush=True)
    if not condition:
        raise AssertionError(name)


class Inputs(HTMLParser):
    def __init__(self, html):
        super().__init__()
        self.values = {}
        self.feed(html)

    def handle_starttag(self, tag, attributes):
        attrs = dict(attributes)
        if tag == 'input' and attrs.get('name'):
            self.values[attrs['name']] = attrs.get('value', '')


class Client:
    def __init__(self):
        self.opener = urllib.request.build_opener(
            urllib.request.ProxyHandler({}),
            urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()),
        )
        self.html = ''
        self.url = ''

    def request(self, page='dashboard', data=None, file=None, csrf=True, **params):
        url = BASE + '/?' + urllib.parse.urlencode({'page': page, **params})
        headers = {}
        payload = None
        if data is not None:
            data = dict(data)
            if csrf:
                token = Inputs(self.html).values.get('csrf')
                if token is None:
                    self.request(page, **params)
                    token = Inputs(self.html).values['csrf']
                data['csrf'] = token
            if file:
                boundary = '----classroom-test-' + uuid.uuid4().hex
                parts = []
                for key, value in data.items():
                    parts += [f'--{boundary}\r\nContent-Disposition: form-data; name="{key}"\r\n\r\n{value}\r\n'.encode()]
                filename, content = file
                parts += [f'--{boundary}\r\nContent-Disposition: form-data; name="file"; filename="{filename}"\r\nContent-Type: text/plain\r\n\r\n'.encode(), content, f'\r\n--{boundary}--\r\n'.encode()]
                payload = b''.join(parts)
                headers['Content-Type'] = 'multipart/form-data; boundary=' + boundary
            else:
                payload = urllib.parse.urlencode(data).encode()
        request = urllib.request.Request(url, payload, headers)
        try:
            response = self.opener.open(request, timeout=20)
        except urllib.error.HTTPError as error:
            response = error
        with response:
            self.status = response.status
            self.raw = response.read()
            self.html = self.raw.decode('utf-8', errors='replace')
            self.url = response.geturl()
            self.headers = dict(response.headers)
        if self.status >= 500:
            raise AssertionError(f'Server error for {page}: {self.status}')
        return self.html

    def login(self, username, password=PASSWORD):
        self.request('login')
        self.request('login', {'action': 'login', 'username': username, 'password': password})
        return 'page=dashboard' in self.url


def last_id(html, page):
    ids = re.findall(r'page=' + page + r'(?:&amp;|&)id=(\d+)', html)
    return max(map(int, ids))


def message_id(html, text):
    # A message's edit form contains its ID and the current body.
    for match in re.finditer(r'name="action" value="message_edit".*?name="id" value="(\d+)".*?<textarea[^>]*>(.*?)</textarea>', html, re.S):
        if match.group(2).strip() == text:
            return int(match.group(1))
    raise AssertionError('Sent message was not found')


def run():
    guest = Client()
    guest.request('health')
    check('Health endpoint and database connection', guest.status == 200 and json.loads(guest.html)['status'] == 'ok')
    guest.request('users')
    check('Guest is redirected to login', 'page=login' in guest.url)
    clients = {}
    for name in ('teacher1', 'teacher2', 'student1', 'student2'):
        clients[name] = Client()
        check('Required demo account ' + name, clients[name].login(name))
    t1, t2, s1, s2 = (clients[x] for x in ('teacher1', 'teacher2', 'student1', 'student2'))
    s1.request('users')
    check('Student sees both teachers and both students', all(x in s1.html for x in clients))
    t1.request('users')
    check('Teacher sees all demo members', all(x in t1.html for x in clients))
    for viewer, label in ((s1, 'Student'), (t2, 'Teacher')):
        viewer.request('profile', id=1)
        check(label + ' sees another member and the message form', 'teacher1@lopminh.example' in viewer.html and 'name="recipient_id" value="1"' in viewer.html)

    name = 'verify_' + uuid.uuid4().hex[:10]
    record = {'action': 'student_save', 'id': 0, 'username': name, 'password': PASSWORD,
              'full_name': 'Sinh viên kiểm thử', 'email': name + '@example.test', 'phone': '0901234567'}
    t2.request('student-form', record)
    check('Teacher creates student with all five required fields', 'Đã thêm sinh viên' in t2.html and name in t2.html)
    uid = int(re.search(r'name="id" value="(\d+)"\s*/?>\s*<button[^>]*aria-label="Xóa ' + name + '"', t2.html).group(1))
    temp = Client()
    check('Created student can log in', temp.login(name))
    changed_name = name + '_e'
    edited = {**record, 'id': uid, 'username': changed_name, 'full_name': 'Sinh viên đã sửa', 'email': changed_name + '@example.test', 'phone': '0907654321', 'password': 'Updated1@password'}
    t1.request('student-form', edited, id=uid)
    check('Teacher updates username, password, full name, email and phone', 'Đã cập nhật thông tin sinh viên' in t1.html and changed_name in t1.html)
    temp.request('dashboard')
    check('Teacher password reset invalidates an older student session', 'page=login' in temp.url)
    check('Updated student password works', temp.login(changed_name, 'Updated1@password'))
    temp.request('profile', id=uid)
    check('Updated contact information is visible', 'Sinh viên đã sửa' in temp.html and edited['email'] in temp.html and edited['phone'] in temp.html)
    temp.request('settings', {'action': 'profile_save', 'email': changed_name + '+self@example.test', 'phone': '0901112223', 'password': '', 'username': 'ignored_change', 'full_name': 'Ignored name', 'id': 1})
    check('Student edits own email and phone while username and name remain fixed', changed_name + '+self@example.test' in temp.html and '0901112223' in temp.html and 'Sinh viên đã sửa' in temp.html and '@' + changed_name in temp.html and 'Ignored name' not in temp.html)
    parallel = Client()
    check('Second session before self password change', parallel.login(changed_name, 'Updated1@password'))
    temp.request('settings', {'action': 'profile_save', 'email': changed_name + '+self@example.test', 'phone': '0901112223', 'current_password': 'Updated1@password', 'password': 'NewStudent2@password'})
    check('Student changes own password', 'Đã lưu thông tin cá nhân' in temp.html)
    parallel.request('dashboard')
    check('Self password change invalidates another session', 'page=login' in parallel.url)
    check('New self password works', parallel.login(changed_name, 'NewStudent2@password'))

    temp.request('profile', {'action': 'message_send', 'recipient_id': 1, 'body': ''}, id=1)
    check('Invalid message stays on the intended recipient profile', 'page=profile&id=1' in temp.url and 'Vui lòng nhập đầy đủ' in temp.html)
    body = 'Lời nhắn kiểm thử ' + name
    temp.request('profile', {'action': 'message_send', 'recipient_id': 1, 'body': body}, id=1)
    mid = message_id(temp.html, body)
    check('Student leaves a message on teacher profile', body in temp.html)
    t2.request('profile', id=1)
    check('Other members can view profile messages', body in t2.html)
    s2.request('profile', {'action': 'message_edit', 'id': mid, 'body': 'Unauthorized change'}, id=1)
    check('Another sender cannot edit the message', s2.status == 403)
    s2.request('profile', {'action': 'message_delete', 'id': mid}, id=1)
    check('Another sender cannot delete the message', s2.status == 403)
    temp.request('profile', {'action': 'message_edit', 'id': mid, 'body': body + ' đã sửa'}, id=1)
    check('Sender edits own message', body + ' đã sửa' in temp.html)
    temp.request('profile', {'action': 'message_delete', 'id': mid}, id=1)
    check('Sender deletes own message', body not in temp.html)
    t2.request('profile', {'action': 'message_send', 'recipient_id': uid, 'body': 'Lời nhắn từ giáo viên'}, id=uid)
    teacher_mid = message_id(t2.html, 'Lời nhắn từ giáo viên')
    t2.request('profile', {'action': 'message_edit', 'id': teacher_mid, 'body': 'Giáo viên đã sửa'}, id=uid)
    check('Teacher also sends and edits own message', 'Giáo viên đã sửa' in t2.html)
    t2.request('profile', {'action': 'message_delete', 'id': teacher_mid}, id=uid)
    check('Teacher deletes own message', 'Giáo viên đã sửa' not in t2.html)

    title = 'Bài tập kiểm thử ' + name
    attachment = 'Đề bài kiểm thử: hãy viết một đoạn văn ngắn.\n'.encode()
    t1.request('assignment-new', {'action': 'assignment_create', 'title': title, 'description': 'Nộp file văn bản theo đề bài.', 'due_at': '2027-03-01T17:30'}, file=('de bai.txt', attachment))
    aid = last_id(t1.html, 'assignment')
    check('Teacher uploads an assignment', title in t1.html and 'Đã giao bài tập mới' in t1.html)
    s1.request('assignments')
    check('Student lists uploaded assignments', title in s1.html)
    s1.request('download', type='assignment', id=aid)
    check('Student downloads the exact assignment bytes', s1.status == 200 and s1.raw == attachment and s1.headers.get('Content-Disposition', '').startswith('attachment;'))
    work = ('Bài làm riêng của sinh viên một ' + name + '\n').encode()
    s1.request('assignment', {'action': 'submission_create', 'id': aid}, file=('student one.txt', work), id=aid)
    sid = int(re.search(r'page=download(?:&amp;|&)type=submission(?:&amp;|&)id=(\d+)', s1.html).group(1))
    check('Student submits against the selected assignment', 'Đã nộp bài thành công' in s1.html and 'student one.txt' in s1.html)
    s2.request('assignment', id=aid)
    check('Another student cannot see the submission list or filename', 'student one.txt' not in s2.html and 'Bài làm của sinh viên' not in s2.html)
    s2.request('download', type='submission', id=sid)
    check('Another student cannot download that submission', s2.status == 403)
    for teacher, label in ((t1, 'Teacher1'), (t2, 'Teacher2')):
        teacher.request('assignment', id=aid)
        check(label + ' sees the submission list', 'Bài làm của sinh viên' in teacher.html and 'student one.txt' in teacher.html)
        teacher.request('download', type='submission', id=sid)
        check(label + ' downloads exact submitted bytes', teacher.raw == work)
    revised = ('Bài làm đã cập nhật ' + name + '\n').encode()
    s1.request('assignment', {'action': 'submission_create', 'id': aid}, file=('student revised.txt', revised), id=aid)
    check('Resubmission replaces the previous filename', 'student revised.txt' in s1.html and 'student one.txt' not in s1.html)
    s1.request('download', type='submission', id=sid)
    check('Resubmission keeps the record and updates downloadable bytes', s1.raw == revised)

    poem = ('Nắng mai ghé cửa lớp em\nBạn cùng trang vở viết thêm mỗi ngày.\n' + name).encode()
    challenge_title = 'Thử thách kiểm thử ' + name
    t2.request('challenge-new', {'action': 'challenge_create', 'title': challenge_title, 'hint': 'Ba từ nói về một buổi học mới.'}, file=('buoi hoc moi.txt', poem))
    cid = last_id(t2.html, 'challenge')
    check('Teacher creates challenge from a TXT file and hint', challenge_title in t2.html and 'Đã mở thử thách' in t2.html)
    s1.request('challenge', id=cid)
    check('Student initially sees hint without answer or content', 'Ba từ nói về một buổi học mới.' in s1.html and 'buoi hoc moi' not in s1.html and 'Nắng mai ghé cửa' not in s1.html)
    s1.request('challenge', {'action': 'challenge_guess', 'id': cid, 'answer': 'dap an khac'}, id=cid)
    check('Incorrect guess does not reveal content', 'Chưa chính xác' in s1.html and 'Nắng mai ghé cửa' not in s1.html)
    s1.request('challenge', {'action': 'challenge_guess', 'id': cid, 'answer': 'buoi hoc moi'}, id=cid)
    check('Correct filename stem returns the exact TXT content', poem.decode() in s1.html and 'Chính xác!' in s1.html)
    s1.request('challenge', id=cid)
    check('Refresh requires another correct guess to show content', 'Nắng mai ghé cửa' not in s1.html and 'Đã khám phá' in s1.html)
    s2.request('challenge', {'action': 'challenge_guess', 'id': cid, 'answer': 'BUOI HOC MOI.TXT'}, id=cid)
    check('Answer matching accepts filename extension and letter case', poem.decode() in s2.html)

    for page in ('student-form', 'assignment-new', 'challenge-new'):
        s1.request(page)
        check('Teacher-only page blocks student: ' + page, s1.status == 403)
    s1.request('users', {'action': 'student_delete', 'id': uid})
    check('Student cannot invoke teacher management actions', s1.status == 403)
    temp.request('settings', {'action': 'profile_save', 'email': 'x@example.test', 'phone': '0901234567'}, csrf=False)
    check('State-changing requests require the form token', temp.status == 403)
    t1.request('users', {'action': 'student_delete', 'id': uid})
    check('Teacher deletes the test student', changed_name not in t1.html and 'Đã xóa sinh viên' in t1.html)
    temp.request('dashboard')
    check('Deleted student session no longer accesses the application', 'page=login' in temp.url)
    t1.request('dashboard', {'action': 'logout'})
    t1.request('users')
    check('Logout removes access', 'page=login' in t1.url)


if __name__ == '__main__':
    try:
        run()
    finally:
        target = os.environ.get('TEST_RESULTS_PATH')
        if target:
            Path(target).write_text(json.dumps({'base_url': BASE, 'results': RESULTS}, ensure_ascii=False, indent=2))
    print(f'{len(RESULTS)} / {len(RESULTS)} checks passed')
