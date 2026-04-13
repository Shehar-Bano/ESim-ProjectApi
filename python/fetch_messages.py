import sys
import json
import requests
from bs4 import BeautifulSoup
import warnings

# Suppress warnings from requests (like SSL warnings)
warnings.filterwarnings("ignore")

def fetch_messages_for_number(number_url):
    result = {'messages': [], 'error': None}

    try:
        headers = {'User-Agent': 'Mozilla/5.0'}
        response = requests.get(number_url, headers=headers, timeout=15)
        response.raise_for_status()  # Raise HTTPError for non-200 responses

        soup = BeautifulSoup(response.text, 'html.parser')
        message_rows = soup.select('div.row.message_details')

        if not message_rows:
            result['error'] = 'No messages found on the page'
            return result

        for row in message_rows:
            # Extract message
            msg_span = row.select_one('.msgg span')
            msg_div = row.select_one('.msgg')
            message_content = (msg_span.text.strip() if msg_span else
                               msg_div.text.strip() if msg_div else 'No message')
            message_content = message_content.replace('Message', '').strip()

            # Extract sender
            sender_a = row.select_one('.senderr a')
            sender_div = row.select_one('.senderr')
            sender = (sender_a.text.strip() if sender_a else
                      sender_div.text.replace('Sender', '').strip() if sender_div else 'Unknown')

            # Extract time
            time_element = row.select_one('.time')
            time = time_element.text.replace('Time', '').strip() if time_element else 'Unknown time'

            result['messages'].append({
                'sender': sender,
                'message': message_content,
                'time': time
            })

    except Exception as e:
        # Always return valid JSON even on errors
        result['error'] = str(e)

    return result

if __name__ == "__main__":
    try:
        if len(sys.argv) < 2:
            raise ValueError("number_url is required")

        number_url = sys.argv[1]
        data = fetch_messages_for_number(number_url)

        # Print JSON only
        print(json.dumps(data, ensure_ascii=False))

    except Exception as e:
        # Catch all other errors and still return JSON
        print(json.dumps({'messages': [], 'error': str(e)}))

# import sys
# import json
# import requests
# from bs4 import BeautifulSoup

# def fetch_messages_for_number(number_url):
#     result = {
#         'messages': [],
#         'error': None
#     }

#     try:
#         headers = {'User-Agent': 'Mozilla/5.0'}
#         response = requests.get(number_url, headers=headers)

#         if response.status_code == 200:
#             soup = BeautifulSoup(response.text, 'html.parser')
#             message_rows = soup.select('div.row.message_details')

#             if message_rows:
#                 for row in message_rows:
#                     # Extract message content
#                     msg_span = row.select_one('.msgg span')
#                     msg_div = row.select_one('.msgg')
#                     message_content = (msg_span.text.strip() if msg_span else
#                                        msg_div.text.strip() if msg_div else 'No message')
#                     message_content = message_content.replace('Message', '').strip()

#                     # Extract sender
#                     sender_a = row.select_one('.senderr a')
#                     sender_div = row.select_one('.senderr')
#                     sender = (sender_a.text.strip() if sender_a else
#                               sender_div.text.replace('Sender', '').strip() if sender_div else 'Unknown')

#                     # Extract time
#                     time_element = row.select_one('.time')
#                     time = time_element.text.replace('Time', '').strip() if time_element else 'Unknown time'

#                     result['messages'].append({
#                         'sender': sender,
#                         'message': message_content,
#                         'time': time
#                     })
#             else:
#                 result['error'] = 'No messages found on the page'
#         else:
#             result['error'] = f'Failed to load: HTTP {response.status_code}'

#     except Exception as e:
#         result['error'] = f'Error fetching messages: {e}'

#     return result

# if __name__ == "__main__":
#     if len(sys.argv) < 2:
#         print(json.dumps({'error': 'number_url is required'}))
#         sys.exit(1)

#     number_url = sys.argv[1]
#     data = fetch_messages_for_number(number_url)
#     print(json.dumps(data))
