from fastapi import APIRouter, WebSocket, WebSocketDisconnect
from typing import Dict, Set

router = APIRouter()


class WebSocketManager:
    def __init__(self):
        self.active_connections: Dict[int, Set[WebSocket]] = {}  # video_id -> set of websockets

    async def connect(self, websocket: WebSocket, video_id: int):
        await websocket.accept()
        if video_id not in self.active_connections:
            self.active_connections[video_id] = set()
        self.active_connections[video_id].add(websocket)

    def disconnect(self, websocket: WebSocket, video_id: int):
        if video_id in self.active_connections:
            self.active_connections[video_id].discard(websocket)

    async def broadcast(self, data: dict):
        video_id = data.get("video_id")
        if video_id and video_id in self.active_connections:
            for ws in self.active_connections[video_id]:
                try:
                    await ws.send_json(data)
                except:
                    pass


manager = WebSocketManager()


@router.websocket("/ws/video/{video_id}")
async def websocket_endpoint(websocket: WebSocket, video_id: int):
    await manager.connect(websocket, video_id)
    try:
        while True:
            await websocket.receive_text()  # keep connection alive
    except WebSocketDisconnect:
        manager.disconnect(websocket, video_id)