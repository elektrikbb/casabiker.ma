import hashlib
import time
import requests

# ==================== CONFIGURATION ====================
# Replace these placeholder values with your actual info:
NGROK_BASE_URL = "http://localhost:8989"
API_KEY = "sahbichawalahada"

TELEGRAM_BOT_TOKEN = "8853741334:AAFnn6deVbllCnygvXXhAvS_sqIbDg6KsRE"
TELEGRAM_CHAT_ID = "8156581844"
# =======================================================

GET_ORDERS_URL = f"{NGROK_BASE_URL}/get_orders.php"
DELETE_ORDER_URL = f"{NGROK_BASE_URL}/delete_order.php"

HEADERS = {"X-API-Key": API_KEY}


def send_telegram_message(text):
  """Sends an order notification message via the Telegram Bot API."""
  url = f"https://api.telegram.org/bot{TELEGRAM_BOT_TOKEN}/sendMessage"
  payload = {
      "chat_id": TELEGRAM_CHAT_ID,
      "text": text,
      "parse_mode": "Markdown",
  }
  try:
    response = requests.post(url, json=payload, timeout=10)
    result = response.json()
    if result.get("ok"):
      print("[+] Order successfully dispatched to Telegram.")
      return True
    else:
      print(f"[-] Telegram API Error: {result.get('description')}")
      return False
  except Exception as e:
    print(f"[-] Network error while reaching Telegram: {e}")
    return False


def delete_processed_order(order_hash):
  """Deletes the processed order from the PHP flat-file backend using line hash verification."""
  try:
    response = requests.post(
        DELETE_ORDER_URL, headers=HEADERS, data={"hash": order_hash}, timeout=10
    )
    result = response.json()
    if result.get("success"):
      print(f"[+] Successfully purged processed order hash: {order_hash[:8]}...")
      return True
    else:
      print(
          f"[-] Failed to delete order from server: {result.get('message')}"
      )
      return False
  except Exception as e:
    print(f"[-] Network error while reaching delete endpoint: {e}")
    return False


def poll_orders():
  """Polls the PHP backend every 10 seconds for unprocessed orders."""
  print(
      f"[*] Starting Telegram Order Dispatcher. Polling {GET_ORDERS_URL} every"
      " 10 seconds..."
  )

  while True:
    try:
      response = requests.get(GET_ORDERS_URL, headers=HEADERS, timeout=10)
      if response.status_code == 200:
        data = response.json()
        orders = data.get("orders", [])

        if orders:
          print(f"[*] Found {len(orders)} new order(s) to process.")
          for order in orders:
            order_hash = order.get("hash")
            full_name = order.get("fullName")
            city = order.get("city")
            phone = order.get("phone")
            pack = order.get("pack")
            timestamp = order.get("timestamp")

            # Format the notification text for Telegram
            telegram_text = (
                "🚨 *طلب جديد مقعد دراجة أطفال 🇲🇦*\n\n"
                f"👤 *الاسم الكامل:* {full_name}\n"
                f"🏙️ *المدينة:* {city}\n"
                f"📱 *الهاتف:* `{phone}`\n"
                f"📦 *العرض:* {pack}\n"
                f"🕒 *الوقت:* {timestamp}"
            )

            # Send to Telegram and delete from backend if successful
            if send_telegram_message(telegram_text):
              delete_processed_order(order_hash)
        else:
          print(
              "[-] No new orders found. Waiting 10 seconds...",
              end="\r",
              flush=True,
          )
      else:
        print(f"[-] Server returned status code: {response.status_code}")

    except Exception as e:
      print(f"[-] Error during polling: {e}")

    time.sleep(10)


if __name__ == "__main__":
  poll_orders()