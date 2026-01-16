# API-IARA 🧜‍♀️

**API-IARA** é uma solução de automação híbrida (Python + PHP) desenvolvida para capturar leads de fontes externas e sincronizá-los automaticamente com o Google Sheets.

## 📋 Funcionalidades

* **Captura de Leads (`fetch_leads.py`):** Consulta APIs externas para buscar novos dados de contatos/leads.
* **Sincronização com Google Sheets (`sync_sheets.py`):** Envia e atualiza os dados organizados diretamente em planilhas na nuvem.
* **Integração Híbrida:** Utiliza Python para o processamento pesado de dados e PHP (`index.php`, `run_sync.php`) para gatilhos web ou interfaces de execução.
* **Gerenciamento de Configurações:** Centraliza credenciais e parâmetros no `config.py`.

## 🛠️ Tecnologias Utilizadas

* ![Python](https://img.shields.io/badge/Python-3.x-blue?style=flat&logo=python)
* ![PHP](https://img.shields.io/badge/PHP-8.x-purple?style=flat&logo=php)
* **Google Sheets API** (via `gspread` ou `google-api-python-client`)
* **Requests** (para requisições HTTP)
* **Pandas** (para manipulação de dados)

## 📂 Estrutura do Projeto

| Arquivo | Descrição |
| :--- | :--- |
| `main.py` | Arquivo principal que orquestra a execução dos scripts Python. |
| `fetch_leads.py` | Módulo responsável por buscar dados da API de origem. |
| `sync_sheets.py` | Lógica de conexão e escrita no Google Sheets. |
| `sheets.py` | Funções auxiliares para manipulação da planilha. |
| `config.py` | Variáveis de ambiente, URLs e configurações de acesso. |
| `index.php` | Interface web para visualização ou controle. |
| `run_sync.php` | Script PHP para disparar a sincronização via servidor web. |

## 🚀 Como Executar

### Pré-requisitos
1.  Python 3 instalado.
2.  Servidor local para PHP (XAMPP, Apache, etc) - *Opcional se rodar apenas via terminal*.
3.  Credenciais do Google Cloud Console (`credentials.json` ou similar).

### Passo a Passo

1.  **Clone o repositório:**
    ```bash
    git clone [https://github.com/Matheus-Mbs/API-IARA.git](https://github.com/Matheus-Mbs/API-IARA.git)
    cd API-IARA
    ```

2.  **Configure o ambiente Python:**
    ```bash
    # Crie o ambiente virtual
    python -m venv venv

    # Ative o ambiente
    # Windows:
    .\venv\Scripts\activate
    # Linux/Mac:
    source venv/bin/activate

    # Instale as dependências
    pip install -r requirements.txt
    ```

3.  **Configuração:**
    * Certifique-se de que o arquivo `config.py` contém as chaves corretas.
    * Adicione seu arquivo de credenciais JSON do Google na pasta raiz (se necessário).

4.  **Rodando a aplicação:**

    * **Via Terminal (Python):**
        ```bash
        python main.py
        ```

    * **Via Navegador (PHP):**
        Acesse `http://localhost/API-IARA/index.php` (ajuste a URL conforme sua pasta no XAMPP/htdocs).

## ⚠️ Notas Importantes
* **Segurança:** Nunca suba arquivos com senhas reais ou chaves de API (`credentials.json`, etc) para o GitHub. Use o `.gitignore`.
* **Logs:** Verifique a saída do terminal para confirmar se a sincronização ocorreu com sucesso.

---
Desenvolvido por [Matheus Mbs](https://github.com/Matheus-Mbs)