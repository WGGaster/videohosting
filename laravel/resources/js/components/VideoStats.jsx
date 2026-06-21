import React, { useEffect, useState } from 'react';

export default function VideoStats({ videoId, videoOwner }) {
    const [stats, setStats] = useState({
        views: 0,
        likes: 0,
        subscribers: 0
    });

    useEffect(() => {
        // Загружаем начальные данные через REST API
        fetch(`https://api.vh.khalitov.ai-info.ru/api/v1/videos/${videoId}`)
            .then(res => res.json())
            .then(data => {
                setStats({
                    views: data.views_count || 0,
                    likes: data.likes_count || 0,
                    subscribers: 0
                });
            })
            .catch(err => console.error('API error:', err));

        // Подключаемся к WebSocket
        const ws = new WebSocket(`wss://api.vh.khalitov.ai-info.ru/ws/video/${videoId}`);

        ws.onopen = () => {
            console.log('WebSocket connected for video', videoId);
        };

        ws.onmessage = (event) => {
            const data = JSON.parse(event.data);
            console.log('WS message:', data);

            if (data.event === 'video.updated') {
                setStats(prev => ({ ...prev, views: data.views_count }));
            } else if (data.event === 'video.liked') {
                setStats(prev => ({ ...prev, likes: data.likes_count }));
            }
        };

        ws.onerror = (error) => {
            console.error('WebSocket error:', error);
        };

        // Очистка при размонтировании компонента
        return () => {
            ws.close();
        };
    }, [videoId]);

    return (
        <div className="flex gap-6 mt-4 mb-4">
            <div className="bg-gray-100 rounded-lg px-4 py-2">
                <span className="text-gray-600 text-sm">Просмотры</span>
                <p className="text-xl font-bold">{stats.views}</p>
            </div>
            <div className="bg-gray-100 rounded-lg px-4 py-2">
                <span className="text-gray-600 text-sm">Лайки</span>
                <p className="text-xl font-bold">{stats.likes}</p>
            </div>
            <div className="bg-gray-100 rounded-lg px-4 py-2">
                <span className="text-gray-600 text-sm">Подписчики</span>
                <p className="text-xl font-bold">{stats.subscribers}</p>
            </div>
        </div>
    );
}