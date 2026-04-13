import sys
import requests
from bs4 import BeautifulSoup
import json

def load_contacts(country_url):
    numbers_model = []

    try:
        response = requests.get(country_url)
        response.raise_for_status()

        soup = BeautifulSoup(response.text, 'html.parser')
        items = soup.select("div.container.wrapper section ul li")

        for item in items:
            a_tag = item.find("a")
            if not a_tag:
                continue

            number_span = a_tag.select_one("span span")
            number = number_span.text.strip() if number_span else ""

            img_tag = a_tag.find("img")
            image = img_tag['src'] if img_tag else ""

            href = a_tag['href'] if 'href' in a_tag.attrs else ""

            if image.startswith("/"):
                image = "https://receive-sms-number.com" + image
            if href.startswith("/"):
                href = "https://receive-sms-number.com" + href

            if number and href:
                numbers_model.append({
                    'country': href,
                    'number': number,
                    'flag': image
                })

    except Exception as e:
        print(f"Error loading contacts: {e}", file=sys.stderr)

    return numbers_model

if __name__ == "__main__":
    if len(sys.argv) < 2:
        print(json.dumps([]))
        sys.exit(0)

    url = sys.argv[1]
    result = load_contacts(url)
    print(json.dumps(result))
