import requests
from bs4 import BeautifulSoup
import pandas as pd
df = pd.read_csv('get_franchise_category_ids.csv')

for index, row in df.iterrows():
    print('------------------------------------------------')
    category_name = row['category_name']
    url = row['url']
    print(f"Listning : {url}")
    print(f"Category Name :: {category_name}")
    response = requests.get(url,verify=False)
    soup = BeautifulSoup(response.content, 'html.parser')
    try :
        body = soup.find('body')
        cat_id = body['class'][3][9:] 
        print(f'category id :: {cat_id}')
    except :
        cat_id = 0
        print(f'category id :: {cat_id}')
    print('------------------------------------------------')
    df.loc[index, 'category_id'] = cat_id

df.to_csv('updated_data.csv', index=False)
