import sys
import requests
from bs4 import BeautifulSoup
import json

def load_sms(sms_url):
    messages = []

    try:
        response = requests.get(sms_url)
        response.raise_for_status()

        soup = BeautifulSoup(response.text, 'html.parser')
        sms_elements = soup.select("ul.messagesList li.message")

        for el in sms_elements:
            # MESSAGE
            message_el = el.select_one("div.talktext > p")
            message = message_el.get_text(strip=True) if message_el else None

            # METADATA SPANS
            meta_spans = el.select("div.metadata > span")
            from_ = None
            time_ = None

            if meta_spans:
                first_span = meta_spans[0].select_one("span[dir='ltr']")
                from_ = first_span.get_text(strip=True) if first_span else "Unknown"
                time_ = meta_spans[1].get_text(strip=True) if len(meta_spans) > 1 else ""

            if message:
                messages.append({
                    "from": from_ or "Unknown",
                    "time": time_ or "",
                    "message": message
                })

    except Exception as e:
        print(json.dumps({"error": str(e)}))
        sys.exit(1)

    return messages

if __name__ == "__main__":
    if len(sys.argv) < 2:
        print(json.dumps([]))
        sys.exit(0)

    sms_url = sys.argv[1]
    result = load_sms(sms_url)
    print(json.dumps(result))
