from dotenv import load_dotenv
from google import genai


load_dotenv()


cliente = genai.Client()

resposta = cliente.models.generate_content(
    model="gemini-2.5-flash",
    contents="Escreva um texto de 100 palavras sobre a importância da inteligência artificial na educação.",
)

print(resposta.text)