from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from contextlib import asynccontextmanager
import asyncio
import sys
sys.path.append('/app')
from routers import videos, ws
from redis_subscriber import redis_listener

@asynccontextmanager
async def lifespan(app: FastAPI):
    task = asyncio.create_task(redis_listener(ws.manager))
    yield
    task.cancel()

app = FastAPI(title="Videohosting API", lifespan=lifespan)

# Добавь CORS
app.add_middleware(
    CORSMiddleware,
    allow_origins=["https://vh.khalitov.ai-info.ru"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

app.include_router(videos.router)
app.include_router(ws.router)

@app.get("/")
async def root():
    return {"status": "ok", "service": "FastAPI"}

@app.get("/health")
async def health():
    return {"status": "healthy"}