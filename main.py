from config import MermaidConfig
import fetch_leads
import sheets
import sys

def run_integration():
    try:
        print("Buscando leads")
        leads = fetch_leads.get_leads(MermaidConfig.API_URL, MermaidConfig.HEADERS)

        fetch_leads.write_json(leads)
        print("JSON salvo com sucesso!")

    except Exception as e:
        print(f"Ocorreu um erro: {e}")
        sys.exit(1)

if __name__ == "__main__":
    run_integration()