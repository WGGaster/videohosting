import React, { useEffect, useState } from 'react';

export default function VideoStats({ videoId, videoOwner, initialViews }) {
    const [stats, setStats] = useState({
        views: parseInt(initialViews) || 0,
        likes: 0,
        subscribers: 0
    });
    const [liked, setLiked] = useState(false);

    useEffect(() => {
        // Запрашиваем актуальные данные через REST
        fetch(`https://api.vh.khalitov.ai-info.ru/api/v1/videos/${videoId}?user_id=1`)
            .then(res => res.json())
            .then(data => {
                setStats({
                    views: data.views_count || 0,
                    likes: data.likes_count || 0,
                    subscribers: 0
                });
                setLiked(data.liked_by_me || false);
            })
            .catch(err => console.error('API error:', err));

        // Подключаем WebSocket
        const ws = new WebSocket(`wss://api.vh.khalitov.ai-info.ru/ws/video/${videoId}`);

        ws.onmessage = (event) => {
            const data = JSON.parse(event.data);
            if (data.event === 'video.updated') {
                setStats(prev => ({ ...prev, views: data.views_count }));
            } else if (data.event === 'video.liked') {
                setStats(prev => ({ ...prev, likes: data.likes_count }));
            }
        };

        return () => ws.close();
    }, [videoId]);

    const handleLike = async () => {
        try {
            const res = await fetch(
                `https://api.vh.khalitov.ai-info.ru/api/v1/videos/${videoId}/like?user_id=1`,
                { method: 'POST' }
            );
            const data = await res.json();
            setLiked(data.liked);
            setStats(prev => ({ ...prev, likes: data.likes_count }));
        } catch (err) {
            console.error('Like error:', err);
        }
    };

    return (
        <div className="flex gap-6 mt-4 mb-4">
            <div className="bg-gray-100 rounded-lg px-4 py-2">
                <span className="text-gray-600 text-sm">Просмотры</span>
                <p className="text-xl font-bold">{stats.views}</p>
            </div>
            <div className="bg-gray-100 rounded-lg px-4 py-2">
                <span className="text-gray-600 text-sm">Лайки</span>
                <p className="text-xl font-bold">{stats.likes}</p>
                <button 
                    onClick={handleLike}
                    className={`mt-1 px-3 py-1 rounded text-sm ${
                        liked ? 'bg-red-500 text-white' : 'bg-gray-300'
                    }`}
                >
                    {liked ? '❤️' : '🤍'}
                </button>
            </div>
            <div className="bg-gray-100 rounded-lg px-4 py-2">
                <span className="text-gray-600 text-sm">Подписчики</span>
                <p className="text-xl font-bold">{stats.subscribers}</p>
            </div>
        </div>
    );
}