from dotenv import load_dotenv
import os

load_dotenv()

class MermaidConfig:
    TOKEN = os.getenv("MERMAID_API_TOKEN")
    API_URL = "https://stg-api.mermaid.chat/api/leads"
    HEADERS = {"Authorization": f"Bearer {TOKEN}"}

class SheetsConfig:
    FILENAME = "account.json"
    SCOPES = ["https://spreadsheets.google.com/feeds","https://www.googleapis.com/auth/drive",]
    SHEETNAME = "Leads"