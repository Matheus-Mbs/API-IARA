import json
import pandas as pd
import sheets
from config import MermaidConfig, SheetsConfig

def sync():
    try:
        with open("data/leads.json", "r", encoding="utf-8") as f:
            leads = json.load(f)
        
        
        sheets.send_dataframe(leads)
        print("Sincronização com Sheets concluída!")
    except Exception as e:
        print(f"Erro: {e}")

if __name__ == "__main__":
    sync()