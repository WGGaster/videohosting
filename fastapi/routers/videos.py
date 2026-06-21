from fastapi import APIRouter, Depends, HTTPException
from sqlalchemy.ext.asyncio import AsyncSession
from sqlalchemy import select, func
import sys
sys.path.append('/app')
from database import get_db
from models import Video, Like, Comment, User

router = APIRouter(prefix="/api/v1/videos", tags=["videos"])


@router.get("/")
async def list_videos(page: int = 1, limit: int = 12, db: AsyncSession = Depends(get_db)):
    offset = (page - 1) * limit
    result = await db.execute(
        select(Video).order_by(Video.created_at.desc()).offset(offset).limit(limit)
    )
    videos = result.scalars().all()
    return {"videos": [{"id": v.id, "title": v.title, "user_id": v.user_id,
                        "file_path": v.file_path, "views_count": v.views_count} for v in videos]}

@router.get("/{video_id}")
async def get_video(video_id: int, user_id: int = 0, db: AsyncSession = Depends(get_db)):
    result = await db.execute(select(Video).where(Video.id == video_id))
    video = result.scalar_one_or_none()
    if not video:
        raise HTTPException(status_code=404, detail="Video not found")

    likes_result = await db.execute(select(func.count()).where(Like.video_id == video_id))
    likes_count = likes_result.scalar()

    # Проверяем, лайкнул ли пользователь
    liked_by_me = False
    if user_id > 0:
        like_result = await db.execute(
            select(Like).where(Like.video_id == video_id, Like.user_id == user_id)
        )
        liked_by_me = like_result.scalar_one_or_none() is not None

    return {
        "id": video.id, "title": video.title, "user_id": video.user_id,
        "file_path": video.file_path, "views_count": video.views_count,
        "likes_count": likes_count, "liked_by_me": liked_by_me
    }

@router.post("/{video_id}/like")
async def toggle_like(video_id: int, user_id: int, db: AsyncSession = Depends(get_db)):
    existing = await db.execute(
        select(Like).where(Like.video_id == video_id, Like.user_id == user_id)
    )
    like = existing.scalar_one_or_none()

    if like:
        await db.delete(like)
        liked = False
    else:
        like = Like(user_id=user_id, video_id=video_id)
        db.add(like)
        liked = True

    await db.commit()

    likes_count = (await db.execute(select(func.count()).where(Like.video_id == video_id))).scalar()

    return {"liked": liked, "likes_count": likes_count}


@router.get("/{video_id}/comments")
async def get_comments(video_id: int, db: AsyncSession = Depends(get_db)):
    result = await db.execute(
        select(Comment, User.name)
        .join(User, Comment.user_id == User.id)
        .where(Comment.video_id == video_id)
        .order_by(Comment.created_at.desc())
    )
    rows = result.all()
    comments = [{
        "id": row[0].id,
        "user_id": row[0].user_id,
        "user_name": row[1],
        "body": row[0].body,
        "created_at": str(row[0].created_at)
    } for row in rows]
    return {"comments": comments}

@router.post("/{video_id}/comments")
async def add_comment(video_id: int, user_id: int, body: str, db: AsyncSession = Depends(get_db)):
    comment = Comment(user_id=user_id, video_id=video_id, body=body)
    db.add(comment)
    await db.commit()
    return {"id": comment.id, "user_id": comment.user_id, "body": comment.body}
