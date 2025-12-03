// ========================================
// PRODUCT REVIEWS - LOAD & DISPLAY
// ========================================

class ProductReviews {
    constructor(productId) {
        this.productId = productId;
        this.container = document.getElementById('reviewsSection');
        
        if (this.container) {
            this.loadReviews();
        }
    }

    async loadReviews() {
        try {
            const response = await fetch(`/reviews/product/${this.productId}`);
            const data = await response.json();
            
            if (!data.data || data.data.length === 0) {
                this.renderEmpty();
                return;
            }
            
            this.renderReviews(data);
            this.setupImageLightbox();
            
        } catch (error) {
            console.error('Error loading reviews:', error);
            this.renderError();
        }
    }

    renderReviews(data) {
        const avgRating = (data.data.reduce((sum, r) => sum + r.rating, 0) / data.data.length).toFixed(1);
        const totalReviews = data.total;
        
        let html = `
            <div class="rating-summary">
                <div class="row align-items-center">
                    <div class="col-md-4 text-center mb-3 mb-md-0">
                        <div class="rating-score">${avgRating}</div>
                        <div class="review-rating-stars">
                            ${'★'.repeat(Math.round(avgRating))}${'☆'.repeat(5 - Math.round(avgRating))}
                        </div>
                        <div class="rating-count">${totalReviews} đánh giá</div>
                    </div>
                    <div class="col-md-8">
                        ${this.generateRatingBars(data.data)}
                    </div>
                </div>
            </div>
            
            <div class="reviews-list">
        `;
        
        data.data.forEach(review => {
            html += this.renderReviewCard(review);
        });
        
        html += '</div>';
        
        if (data.last_page > 1) {
            html += this.generatePagination(data);
        }
        
        this.container.innerHTML = html;
    }

    renderReviewCard(review) {
        const stars = '★'.repeat(review.rating) + '☆'.repeat(5 - review.rating);
        const userName = review.user ? review.user.name : 'Người dùng';
        const userInitial = userName.charAt(0).toUpperCase();
        const reviewDate = new Date(review.created_at).toLocaleDateString('vi-VN', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        
        let imagesHtml = '';
        if (review.image_urls && review.image_urls.length > 0) {
            imagesHtml = '<div class="review-images mt-3">';
            review.image_urls.forEach(url => {
                imagesHtml += `
                    <img src="${url}" 
                         class="review-image" 
                         alt="Ảnh đánh giá"
                         data-full="${url}"
                    >
                `;
            });
            imagesHtml += '</div>';
        }
        
        return `
            <div class="review-card">
                <div class="review-header">
                    <div class="reviewer-info">
                        <div class="reviewer-avatar">${userInitial}</div>
                        <div>
                            <div class="reviewer-name">${userName}</div>
                            <div class="review-date">${reviewDate}</div>
                        </div>
                    </div>
                    <div class="review-rating">${stars}</div>
                </div>
                <p class="review-comment">${this.escapeHtml(review.comment)}</p>
                ${imagesHtml}
            </div>
        `;
    }

    generateRatingBars(reviews) {
        const ratingCounts = [0, 0, 0, 0, 0];
        
        reviews.forEach(review => {
            ratingCounts[review.rating - 1]++;
        });
        
        const total = reviews.length;
        let html = '';
        
        for (let i = 4; i >= 0; i--) {
            const count = ratingCounts[i];
            const percentage = total > 0 ? Math.round((count / total) * 100) : 0;
            const stars = i + 1;
            
            html += `
                <div class="d-flex align-items-center mb-2">
                    <span class="me-2" style="width: 100px; color: #1a1a1a; font-weight: 500;">
                        ${stars} ★
                    </span>
                    <div class="progress" style="flex: 1; height: 10px;">
                        <div class="progress-bar" 
                             style="width: ${percentage}%; background: #1a1a1a;"
                             role="progressbar" 
                             aria-valuenow="${percentage}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                        </div>
                    </div>
                    <span class="ms-2 text-muted" style="width: 80px; text-align: right;">
                        ${count} (${percentage}%)
                    </span>
                </div>
            `;
        }
        
        return html;
    }

    generatePagination(data) {
        if (data.last_page <= 1) return '';
        
        let html = '<nav class="mt-4"><ul class="pagination justify-content-center">';
        
        for (let i = 1; i <= data.last_page; i++) {
            html += `
                <li class="page-item ${i === data.current_page ? 'active' : ''}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `;
        }
        
        html += '</ul></nav>';
        return html;
    }

    renderEmpty() {
        this.container.innerHTML = `
            <div class="empty-reviews">
                <i class="bi bi-chat-left-text"></i>
                <p class="mb-0">Chưa có đánh giá nào cho sản phẩm này</p>
                <small class="text-muted mt-2 d-block">Hãy là người đầu tiên đánh giá!</small>
            </div>
        `;
    }

    renderError() {
        this.container.innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Không thể tải đánh giá. Vui lòng thử lại sau.
            </div>
        `;
    }

    setupImageLightbox() {
        if (!document.getElementById('imageOverlay')) {
            const overlay = document.createElement('div');
            overlay.id = 'imageOverlay';
            overlay.className = 'image-overlay';
            overlay.innerHTML = `
                <span class="image-overlay-close">&times;</span>
                <img src="" alt="Full image">
            `;
            document.body.appendChild(overlay);
            
            overlay.addEventListener('click', function() {
                this.classList.remove('active');
            });
        }
        
        document.querySelectorAll('.review-image').forEach(img => {
            img.addEventListener('click', function() {
                const overlay = document.getElementById('imageOverlay');
                overlay.querySelector('img').src = this.dataset.full;
                overlay.classList.add('active');
            });
        });
    }

    escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }
}

// Initialize when reviews tab is clicked
document.addEventListener('DOMContentLoaded', () => {
    const reviewsTab = document.querySelector('[data-bs-target="#tab-reviews"]');
    let reviewsLoaded = false;
    
    if (reviewsTab) {
        reviewsTab.addEventListener('click', () => {
            if (!reviewsLoaded) {
                new ProductReviews(PRODUCT_ID);
                reviewsLoaded = true;
            }
        });
    }
});

// CSS for reviews
const reviewsStyle = document.createElement('style');
reviewsStyle.textContent = `
.review-rating-stars {
    color: #1a1a1a;
    font-size: 24px;
    letter-spacing: 4px;
    margin: 12px 0;
}

.rating-count {
    font-size: 14px;
    color: #6c757d;
    margin-top: 8px;
}

.review-images {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.review-image {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    cursor: pointer;
    transition: transform 0.3s ease;
    border: 2px solid #e0e0e0;
}

.review-image:hover {
    transform: scale(1.05);
    border-color: var(--primary-color);
}

.empty-reviews {
    text-align: center;
    padding: 60px 20px;
    background: #f8f9fa;
    border-radius: 16px;
}

.empty-reviews i {
    font-size: 64px;
    color: #dee2e6;
    margin-bottom: 16px;
}

.image-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    z-index: 9999;
    justify-content: center;
    align-items: center;
    cursor: pointer;
}

.image-overlay.active {
    display: flex;
}

.image-overlay img {
    max-width: 90%;
    max-height: 90vh;
    border-radius: 8px;
}

.image-overlay-close {
    position: absolute;
    top: 20px;
    right: 30px;
    color: white;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
}
`;
document.head.appendChild(reviewsStyle);