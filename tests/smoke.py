"""Use only against a fresh disposable test database and server on port 8111."""
import re,os,json,urllib.request as http,urllib.parse as parse,urllib.error
class Session:
 def __init__(self):
  self.client=http.build_opener(http.HTTPCookieProcessor())
 def get(self,url,data=None,headers=None):
  try:r=self.client.open(http.Request(url,parse.urlencode(data).encode() if data else None,headers or {}))
  except urllib.error.HTTPError as e:r=e
  r.status_code=r.code
  r.text=r.read().decode()
  r.json=lambda:json.loads(r.text)
  return r
 post=get
url='http://127.0.0.1:8111/'
student=Session()
office=Session()
pwd=os.environ.get('TEST_PASSWORD','TestExample8')
def read(s,page=''):
 r=s.get(url+page)
 assert r.status_code==200,(page,r.text[:250])
 return r.text
def post(s,action,status=200,**data):
 csrf=re.search('name="csrf" value="([^"]+)',read(s))[1]
 r=s.post(url,data=dict(csrf=csrf,action=action,**data),headers={'X-Requested-With':'XMLHttpRequest'})
 assert r.status_code==status,(action,r.text[:400])
 print(action,r.status_code)
 if status==200:return r.json()['url']
post(student,'register',name='Demo Student',email='student@example.com',phone='9876543210',password=pwd,confirm=pwd)
post(office,'login',email='office@example.com',password=pwd)
for s,pages in [(student,['Home','Admission','Fees','Leave','Profile','Status','Settings','Inbox']),(office,['Home','Admission','Leave','Fees','Students','Courses','Settings','Inbox'])]:
 for p in pages:read(s,'?p='+p)
data=dict(phone='9876543210',address='North',city='Bengaluru',state='KA',pin='560001',guardian='Test',guardian_phone='9876543211',course='1',dob='2004-05-01',grading='Percentage',score='95',passing_year='2022',gender='Other',exam='PUC',institution='Example',mode='Regular')
a=post(student,'apply',**data)
post(student,'apply',422,**data)
def review(ref,kind='Admission',decision='Approved'):
 assert 'Confirm decision' in read(office,ref)
 post(office,'review',kind=kind,ref=ref.split('ref=')[1],decision=decision,remarks='Checked')
review(a,decision='Rejected')
a=post(student,'apply',**data)
review(a)
post(student,'profile',city='New city')
post(student,'profile',422,role='admin')
assert 'New city' in read(student,'?p=Profile') and 'Bengaluru' in read(student,a)
assert '1,20,000' in read(student,'?p=Fees')
def pay(n,t,status=200):return post(student,'pay',status,amount=n,method='UPI',token=t*32)
receipt=pay('50000','a')
assert receipt==pay('50000','a')
pay('30000','b')
pay('40001','c',422)
assert '70,000.00' in read(student,receipt)
assert '₹40,000' in read(student)
leave=dict(kind='Medical',starts='2026-12-10',ends='2026-12-12',reason='Rest')
post(student,'leave',**leave)
post(student,'leave',422,**leave)
review('?p=Leave&ref='+re.search(r'LV-\d+-[A-F0-9]+',read(student,'?p=Leave'))[0],'Leave')
for p in ['Home','Leave','Fees','Status','Admission','Profile']:read(student,'?p='+p)
for p in ['Home','Leave','Fees','Admission','Students','Courses']:read(office,'?p='+p)
post(student,'logout')
post(student,'register',name='Other',email='other@example.com',phone='9876543212',password=pwd,confirm=pwd)
assert student.get(url+receipt).status_code==422
assert student.post(url,data={'action':'logout'}).status_code==422
print('All smoke checks passed')
