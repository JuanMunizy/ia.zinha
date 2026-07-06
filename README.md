# ia.zinha

Chat de suporte técnico com inteligência artificial usando Google Gemini.

## Funcionalidades

- Chat online com IA para suporte técnico
- Streaming de resposta (palavra por palavra, igual ChatGPT)
- Filtro de assunto (responde apenas sobre suporte técnico)
- Interface responsiva e moderna

## Tecnologias

- **Frontend:** HTML + CSS + JavaScript puro
- **Backend:** PHP
- **IA:** Google Gemini 2.5 Flash
- **API:** PHP cURL + Server-Sent Events (SSE)

## Como usar

```bash
# Instalar dependências
composer install

# Iniciar servidor
php -S localhost:8000 -t .
```

Acesse `http://localhost:8000`

## Configuração

Crie um arquivo `.env` na raiz com sua chave da API:

```
GOOGLE_API_KEY="sua_chave_aqui"
```

## Estrutura

```
├── index.php         # Página do chat
├── api.php           # Endpoint da API
├── composer.json     # Dependências PHP
├── main.py           # Script Python original
└── .env              # Chave da API (não versionado)
```
