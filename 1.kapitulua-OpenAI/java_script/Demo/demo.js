import OpenAI from "openai";

if (!process.env.OPENAI_API_KEY) {
  console.error("❌ Error: No se encontró la variable de entorno OPENAI_API_KEY. Asegúrate de configurarla en tu terminal.");
  process.exit(1);
}

const client = new OpenAI({
  apiKey: process.env.OPENAI_API_KEY,
});

const response = await client.chat.completions.create({
  model: "gpt-4o-mini",
  messages: [{ role: "user", content: "cuentame alguna noticia del dia de hoy." }],
});

console.log(response.choices[0].message.content);
