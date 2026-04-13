import requests
from bs4 import BeautifulSoup
import json
import sys

def fetch_phone_numbers():
    url = "https://receive-smss.com/"
    headers = {"User-Agent": "Mozilla/5.0"}

    response = requests.get(url, headers=headers, timeout=15)
    response.raise_for_status()

    soup = BeautifulSoup(response.text, "html.parser")
    number_elements = soup.select(".number-boxes-item")

    all_numbers = []

    for element in number_elements:
        number_el = element.select_one(".number-boxes-itemm-number")
        country_el = element.select_one(".number-boxes-item-country")
        flag_el = element.select_one("img.number-boxes-item-ico")
        link_el = element.select_one("a")

        number = number_el.text.strip() if number_el else None
        country = country_el.text.strip() if country_el else None
        flag_url = flag_el["src"] if flag_el else None

        url_path = link_el["href"] if link_el else ""
        source_url = url_path if url_path.startswith("http") else f"https://receive-smss.com{url_path}"

        if number:
            all_numbers.append({
                "number": number,
                "country": country,
                "flag_url": flag_url,
                "source_url": source_url
            })

    return all_numbers


if __name__ == "__main__":
    try:
        data = fetch_phone_numbers()
        print(json.dumps(data))
        sys.exit(0)
    except Exception as e:
        print(json.dumps({"error": str(e)}))
        sys.exit(1)


# import requests
# from bs4 import BeautifulSoup
# import json

# def fetch_phone_numbers():
#     url = "https://receive-smss.com/"
#     headers = {
#         "User-Agent": "Mozilla/5.0"
#     }

#     try:
#         response = requests.get(url, headers=headers, timeout=10)
#         response.raise_for_status()

#         soup = BeautifulSoup(response.text, "html.parser")
#         number_elements = soup.select(".number-boxes-item")

#         all_numbers = []

#         for element in number_elements:
#             number_el = element.select_one(".number-boxes-itemm-number")
#             country_el = element.select_one(".number-boxes-item-country")
#             flag_el = element.select_one("img.number-boxes-item-ico")
#             link_el = element.select_one("a")

#             number = number_el.text.strip() if number_el else "Unknown"
#             country = country_el.text.strip() if country_el else "Unknown"
#             flag_url = flag_el["src"] if flag_el else None

#             url_path = link_el["href"] if link_el else ""
#             full_url = url_path if url_path.startswith("http") else f"https://receive-smss.com{url_path}"

#             all_numbers.append({
#                 "number": number,
#                 "country": country,
#                 "flag_url": flag_url,
#                 "url": full_url
#             })

#         return all_numbers

#     except requests.RequestException as e:
#         return {"error": str(e)}

# # 🔹 This runs when file is executed directly
# if __name__ == "__main__":
#     result = fetch_phone_numbers()

#     # Print JSON so Laravel can read it
#     print(json.dumps(result, indent=2))
