from fastapi import FastAPI
from contextlib import asynccontextmanager
import asyncio
from routers import videos, ws
from redis_subscriber import redis_listener

@asynccontextmanager
async def lifespan(app: FastAPI):
    # Запускаем Redis listener в фоне
    task = asyncio.create_task(redis_listener(ws.manager))
    yield
    task.cancel()

app = FastAPI(title="Videohosting API", lifespan=lifespan)

app.include_router(videos.router)
app.include_router(ws.router)

@app.get("/")
async def root():
    return {"status": "ok", "service": "FastAPI"}

@app.get("/health")
async def health():
    return {"status": "healthy"}