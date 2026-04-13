

import requests
from bs4 import BeautifulSoup
import json

BASE_URL = "https://receive-sms-number.com"

def fetch_countries():
    url = BASE_URL + "/"
    response = requests.get(url, timeout=15)

    if response.status_code != 200:
        raise Exception("Failed to fetch page")

    soup = BeautifulSoup(response.text, "html.parser")

    items = soup.select("div.container.wrapper section ul li")

    countries = []

    for item in items:
        a = item.find("a")
        if not a:
            continue

        title_tag = a.select_one("span span")
        img_tag = a.select_one("span img")

        title = title_tag.text.strip() if title_tag else ""
        image = img_tag.get("src", "") if img_tag else ""
        href = a.get("href", "")

        if image.startswith("/"):
            image = BASE_URL + image

        if href.startswith("/"):
            href = BASE_URL + href

        if title and href:
            countries.append({
                "country_name": title,
                "country_flag": image,
                "url": href
            })

    return countries


if __name__ == "__main__":
    data = fetch_countries()
    # Output JSON so Laravel can read it
    print(json.dumps(data))
