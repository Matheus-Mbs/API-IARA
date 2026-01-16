import gspread
import pandas as pd
from oauth2client.service_account import ServiceAccountCredentials
from config import MermaidConfig, SheetsConfig
import sys

def send_dataframe(list):
    def create_dataframe(list):
        df = pd.DataFrame(list['leads'])
        # ======= Escolher quais colunas filtrar ======
        columns = ['name', 'email', 'status', 'percentile', 'createdAt']
        return df[columns]

    def prepare_dataframe(df):
        final_data = [df.columns.values.tolist()] + df.values.tolist()
        return final_data
    
    try:
        # Cria o dataframe pelo pandas
        dataframe = create_dataframe(list)
        # Trata o Dataframe para a API do Sheets
        final_data = prepare_dataframe(dataframe)

        # Autenticação
        gc = gspread.service_account(filename=SheetsConfig.FILENAME)
        # Abre a planilha
        sh = gc.open(SheetsConfig.SHEETNAME)
        # Seleciona a aba
        worksheet = sh.get_worksheet(0)

        worksheet.clear()
        worksheet.update(values=final_data, range_name='A1')

        print(f"Sucesso! {len(dataframe)} leads atualizados na planilha.")
    except Exception as e:
        print(f"ERRO CRÍTICO: {e}")
        sys.exit(1)