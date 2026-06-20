from fastapi import FastAPI

app = FastAPI(title="Videohosting API")

@app.get("/")
async def root():
    return {"status": "ok", "service": "FastAPI"}

@app.get("/health")
async def health():
    return {"status": "healthy"}
