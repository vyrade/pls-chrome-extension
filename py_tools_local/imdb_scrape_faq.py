import requests
from bs4 import BeautifulSoup

url = 'https://www.imdb.com/title/tt2442560/faq'
# url = 'https://www.imdb.com/title/tt7049682234/faq'
response = requests.get(url,verify=False)
soup = BeautifulSoup(response.content, 'html.parser')
try :
    faq_ul = soup.find(class_ = 'ipl-zebra-list')
    faq_ul_li = faq_ul.find_all(class_ = 'ipl-zebra-list__item') 
    for li in faq_ul_li:
        question = li.find(class_ = 'faq-question-text')
        answer = li.find(class_ = 'ipl-hideable-container').find('p')
        answer_text =  answer.text
        answer_text = answer_text.replace('Edit','')
        answer_text = answer_text.strip()
        print(question.text)
        print(answer_text)
        print('----------------------------------------------------------------------')
except :
    print('SOme Error Occured')
