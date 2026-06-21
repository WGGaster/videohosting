import React from 'react';
import { createRoot } from 'react-dom/client';
import VideoStats from './VideoStats';

// Находим все контейнеры для React-компонента на странице
document.addEventListener('DOMContentLoaded', () => {
    const containers = document.querySelectorAll('[data-video-stats]');
    
    containers.forEach(container => {
        const videoId = container.dataset.videoId;
        const videoOwner = container.dataset.videoOwner;
        
        if (videoId) {
            const root = createRoot(container);
            root.render(<VideoStats videoId={videoId} videoOwner={videoOwner} />);
        }
    });
});