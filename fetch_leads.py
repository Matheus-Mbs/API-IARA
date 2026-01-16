import requests
import json

def get_leads(API_URL, headers):
    response = requests.get(API_URL, headers=headers)
    response.raise_for_status()
    leads = response.json()
    return leads

def write_json(leads):
    with open("data/leads.json", "w", encoding="utf-8") as f:
      json.dump(leads, f, ensure_ascii=False, indent=2) 