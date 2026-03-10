from google as genai

clients = genai.Client(aip_key="")

masukan = input("mau tanya apa?")
response = clients.models.generate_content(
    model = "gemini-2.0-flash",
    content = masukan
)

print(response.text)