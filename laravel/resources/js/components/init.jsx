import React from 'react';
import { createRoot } from 'react-dom/client';
import VideoStats from './VideoStats';
import Comments from './Comments';

document.addEventListener('DOMContentLoaded', () => {
    // VideoStats
    const statsContainers = document.querySelectorAll('[data-video-stats]');
    statsContainers.forEach(container => {
        const videoId = container.dataset.videoId;
        const videoOwner = container.dataset.videoOwner;
        const initialViews = container.dataset.initialViews;
        if (videoId) {
            const root = createRoot(container);
            root.render(<VideoStats videoId={videoId} videoOwner={videoOwner} initialViews={initialViews} />);
        }
    });

    // Comments
    const commentsContainers = document.querySelectorAll('[data-comments]');
    commentsContainers.forEach(container => {
        const videoId = container.dataset.videoId;
        if (videoId) {
            const root = createRoot(container);
            root.render(<Comments videoId={videoId} />);
        }
    });
});