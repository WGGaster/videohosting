import React, { useEffect, useState } from 'react';

export default function Comments({ videoId }) {
    const [comments, setComments] = useState([]);
    const [newComment, setNewComment] = useState('');

    // Загружаем комментарии при старте
    useEffect(() => {
        fetch(`https://api.vh.khalitov.ai-info.ru/api/v1/videos/${videoId}/comments`)
            .then(res => res.json())
            .then(data => setComments(data.comments || []))
            .catch(err => console.error('Comments error:', err));
    }, [videoId]);

    const handleSubmit = async (e) => {
        e.preventDefault();
        if (!newComment.trim()) return;

        try {
            const res = await fetch(
                `https://api.vh.khalitov.ai-info.ru/api/v1/videos/${videoId}/comments?user_id=1&body=${encodeURIComponent(newComment)}`,
                { method: 'POST' }
            );
            const data = await res.json();
            setComments(prev => [data, ...prev]);
            setNewComment('');
        } catch (err) {
            console.error('Comment error:', err);
        }
    };

    return (
        <div className="mt-4">
            <h3 className="text-xl font-bold mb-4">Комментарии</h3>
            
            {/* Форма отправки */}
            <form onSubmit={handleSubmit} className="mb-4">
                <textarea
                    value={newComment}
                    onChange={(e) => setNewComment(e.target.value)}
                    className="w-full border rounded px-3 py-2"
                    rows="2"
                    placeholder="Напишите комментарий..."
                ></textarea>
                <button 
                    type="submit"
                    className="mt-2 bg-blue-500 text-white px-4 py-2 rounded"
                >
                    Отправить
                </button>
            </form>

            {/* Список комментариев */}
            <div className="space-y-2">
                {comments.map(comment => (
                    <div key={comment.id} className="bg-gray-50 p-3 rounded">
                        <strong>{comment.user_name}</strong>
                        <p className="text-gray-700">{comment.body}</p>
                    </div>
                ))}
            </div>
        </div>
    );
}