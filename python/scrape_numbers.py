import requests
from bs4 import BeautifulSoup
from dataclasses import dataclass
import json
from typing import List, Optional


@dataclass
class EuropeanNumber:
    country: str
    number: str
    flag: Optional[str]


def fetch_numbers() -> List[EuropeanNumber]:
    url = "https://esimplus.me/temporary-numbers"

    headers = {
        "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64)",
        "Accept-Language": "en-US,en;q=0.9",
    }

    response = requests.get(url, headers=headers, timeout=15)
    if response.status_code != 200:
        return []

    soup = BeautifulSoup(response.text, "html.parser")

    numbers_list = soup.select_one("#numbers-list")
    if not numbers_list:
        return []

    wrapper = numbers_list.select_one('[class*="numbers"]')
    if not wrapper:
        return []

    results: List[EuropeanNumber] = []

    for card in wrapper.find_all(recursive=False):
        country_el = card.select_one('[class*="countryName"]')
        number_el = card.select_one('[class*="numberInfo"] span')
        flag_el = card.select_one('[class*="header"] img')

        if not country_el or not number_el:
            continue

        country = country_el.get_text(strip=True)
        number = number_el.get_text(strip=True)

        raw_flag = flag_el["src"] if flag_el and flag_el.has_attr("src") else None
        flag = (
            raw_flag
            if not raw_flag or raw_flag.startswith("http")
            else f"https://esimplus.me{raw_flag}"
        )

        results.append(EuropeanNumber(country, number, flag))

    results.sort(key=lambda x: x.country)
    return results


if __name__ == "__main__":
    results = fetch_numbers()
    # Convert dataclasses to dicts
    output = [vars(item) for item in results]
    # Print ONE valid JSON string
    print(json.dumps(output))
