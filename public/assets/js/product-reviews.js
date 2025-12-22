// ========================================
// PRODUCT REVIEWS - PREMIUM DESIGN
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
            <div class="reviews-container-premium">
                <div class="rating-overview-section">
                    <div class="rating-score-card">
                        <div class="score-main">${avgRating}</div>
                        <div class="score-stars">
                            ${'★'.repeat(Math.round(avgRating))}${'☆'.repeat(5 - Math.round(avgRating))}
                        </div>
                        <div class="score-count">${totalReviews} đánh giá</div>
                    </div>
                    <div class="rating-bars-section">
                        ${this.generateRatingBars(data.data)}
                    </div>
                </div>
                
                <div class="reviews-divider">
                    <span>Tất cả đánh giá</span>
                </div>
                
                <div class="reviews-grid">
        `;
        
        data.data.forEach(review => {
            html += this.renderReviewCard(review);
        });
        
        html += `
                </div>
            </div>
        `;
        
        if (data.last_page > 1) {
            html += this.generatePagination(data);
        }
        
        this.container.innerHTML = html;
    }

    renderReviewCard(review) {
        const stars = '★'.repeat(review.rating) + '☆'.repeat(5 - review.rating);
        const userName = review.user ? review.user.name : 'Người dùng';
        
        // Avatar colors - Elegant palette
        const colors = [
            { bg: 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)', text: '#fff' },
            { bg: 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)', text: '#fff' },
            { bg: 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)', text: '#fff' },
            { bg: 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)', text: '#fff' },
            { bg: 'linear-gradient(135deg, #fa709a 0%, #fee140 100%)', text: '#fff' },
            { bg: 'linear-gradient(135deg, #30cfd0 0%, #330867 100%)', text: '#fff' },
            { bg: 'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)', text: '#333' },
            { bg: 'linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%)', text: '#333' }
        ];
        
        const colorIndex = userName.charCodeAt(0) % colors.length;
        const avatarColor = colors[colorIndex];
        const userInitial = userName.charAt(0).toUpperCase();
        
        const reviewDate = new Date(review.created_at).toLocaleDateString('vi-VN', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
        
        let imagesHtml = '';
        if (review.image_urls && review.image_urls.length > 0) {
            imagesHtml = '<div class="review-images-compact">';
            review.image_urls.forEach((url, index) => {
                if (index < 3) { // Chỉ hiển thị tối đa 3 ảnh
                    imagesHtml += `
                        <div class="review-img-item">
                            <img src="${url}" 
                                 class="review-img" 
                                 alt="Ảnh ${index + 1}"
                                 data-full="${url}"
                            >
                        </div>
                    `;
                }
            });
            if (review.image_urls.length > 3) {
                imagesHtml += `
                    <div class="review-img-more">
                        +${review.image_urls.length - 3}
                    </div>
                `;
            }
            imagesHtml += '</div>';
        }
        
        return `
            <div class="review-item-premium">
                <div class="review-top">
                    <div class="reviewer-profile">
                        <div class="avatar-gradient" style="background: ${avatarColor.bg}; color: ${avatarColor.text}">
                            ${userInitial}
                        </div>
                        <div class="reviewer-meta">
                            <div class="reviewer-name">${userName}</div>
                            <div class="review-time">${reviewDate}</div>
                        </div>
                    </div>
                    <div class="review-stars">${stars}</div>
                </div>
                <div class="review-body">
                    <p class="review-text">${this.escapeHtml(review.comment)}</p>
                    ${imagesHtml}
                </div>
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
                <div class="rating-bar-item">
                    <span class="bar-label">${stars}★</span>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: ${percentage}%"></div>
                    </div>
                    <span class="bar-value">${count}</span>
                </div>
            `;
        }
        
        return html;
    }

    generatePagination(data) {
        if (data.last_page <= 1) return '';
        
        let html = '<div class="reviews-pagination">';
        
        for (let i = 1; i <= data.last_page; i++) {
            html += `
                <button class="page-btn ${i === data.current_page ? 'active' : ''}" data-page="${i}">
                    ${i}
                </button>
            `;
        }
        
        html += '</div>';
        return html;
    }

    renderEmpty() {
        this.container.innerHTML = `
            <div class="empty-state-premium">
                <div class="empty-icon-wrapper">
                    <i class="bi bi-chat-left-text"></i>
                </div>
                <h4>Chưa có đánh giá</h4>
                <p>Hãy là người đầu tiên chia sẻ trải nghiệm về sản phẩm này</p>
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
        if (!document.getElementById('imgLightbox')) {
            const lightbox = document.createElement('div');
            lightbox.id = 'imgLightbox';
            lightbox.className = 'lightbox-overlay';
            lightbox.innerHTML = `
                <button class="lightbox-close">&times;</button>
                <img src="" alt="Preview">
            `;
            document.body.appendChild(lightbox);
            
            lightbox.addEventListener('click', function(e) {
                if (e.target === this || e.target.classList.contains('lightbox-close')) {
                    this.classList.remove('active');
                }
            });
        }
        
        document.querySelectorAll('.review-img').forEach(img => {
            img.addEventListener('click', function() {
                const lightbox = document.getElementById('imgLightbox');
                lightbox.querySelector('img').src = this.dataset.full;
                lightbox.classList.add('active');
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

// Initialize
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

// ========================================
// PREMIUM CSS - COMPACT & ELEGANT
// ========================================
const reviewsStyle = document.createElement('style');
reviewsStyle.textContent = `
/* Container */
.reviews-container-premium {
    max-width: 100%;
}

/* ===== RATING OVERVIEW - WHITE THEME ===== */
.rating-overview-section {
    display: grid;
    grid-template-columns: 180px 1fr;
    gap: 40px;
    padding: 40px;
    background: #fff;
    border: 2px solid #e0e0e0;
    border-radius: 16px;
    margin-bottom: 32px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
}

.rating-score-card {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 2px solid #dee2e6;
    border-radius: 12px;
    padding: 24px;
}

.score-main {
    font-size: 56px;
    font-weight: 800;
    color: #1a1a1a;
    line-height: 1;
    margin-bottom: 8px;
}

.score-stars {
    color: #FFB800;
    font-size: 20px;
    letter-spacing: 2px;
    margin-bottom: 8px;
}

.score-count {
    color: #666;
    font-size: 14px;
    font-weight: 600;
}

/* Rating Bars */
.rating-bars-section {
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 14px;
}

.rating-bar-item {
    display: grid;
    grid-template-columns: 50px 1fr 50px;
    align-items: center;
    gap: 16px;
}

.bar-label {
    color: #1a1a1a;
    font-weight: 700;
    font-size: 15px;
}

.bar-track {
    height: 10px;
    background: #f0f0f0;
    border-radius: 5px;
    overflow: hidden;
    border: 1px solid #e0e0e0;
}

.bar-fill {
    height: 100%;
    background: linear-gradient(90deg, #FFB800 0%, #FF8C00 100%);
    border-radius: 5px;
    transition: width 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.bar-value {
    color: #666;
    font-size: 15px;
    font-weight: 700;
    text-align: right;
}

/* Divider */
.reviews-divider {
    position: relative;
    text-align: center;
    margin: 40px 0 32px;
}

.reviews-divider span {
    background: #fff;
    padding: 0 20px;
    color: #666;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
    position: relative;
    z-index: 1;
}

.reviews-divider::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 0;
    right: 0;
    height: 1px;
    background: #e0e0e0;
}

/* ===== REVIEWS GRID ===== */
.reviews-grid {
    display: grid;
    gap: 16px;
}

.review-item-premium {
    background: #fff;
    border: 1px solid #e0e0e0;
    border-radius: 12px;
    padding: 20px;
    transition: all 0.3s ease;
}

.review-item-premium:hover {
    border-color: #1a1a1a;
    box-shadow: 0 4px 16px rgba(0,0,0,0.08);
    transform: translateY(-2px);
}

/* Review Top */
.review-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.reviewer-profile {
    display: flex;
    gap: 12px;
    align-items: center;
}

.avatar-gradient {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    font-weight: 700;
    flex-shrink: 0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}

.reviewer-meta {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.reviewer-name {
    font-weight: 700;
    font-size: 15px;
    color: #1a1a1a;
}

.review-time {
    font-size: 12px;
    color: #999;
}

.review-stars {
    color: #FFB800;
    font-size: 16px;
    letter-spacing: 1px;
    flex-shrink: 0;
}

/* Review Body */
.review-body {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.review-text {
    color: #333;
    font-size: 14px;
    line-height: 1.6;
    margin: 0;
}

/* Review Images - Compact */
.review-images-compact {
    display: flex;
    gap: 8px;
}

.review-img-item {
    width: 80px;
    height: 80px;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid #e0e0e0;
    flex-shrink: 0;
}

.review-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.review-img:hover {
    transform: scale(1.1);
}

.review-img-more {
    width: 80px;
    height: 80px;
    border-radius: 8px;
    background: #f5f5f5;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #666;
    border: 1px solid #e0e0e0;
}

/* ===== LIGHTBOX ===== */
.lightbox-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.95);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}

.lightbox-overlay.active {
    display: flex;
}

.lightbox-overlay img {
    max-width: 90%;
    max-height: 90vh;
    border-radius: 8px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.5);
}

.lightbox-close {
    position: absolute;
    top: 20px;
    right: 30px;
    background: none;
    border: none;
    color: #fff;
    font-size: 48px;
    cursor: pointer;
    line-height: 1;
    transition: transform 0.2s;
}

.lightbox-close:hover {
    transform: scale(1.2);
}

/* ===== PAGINATION ===== */
.reviews-pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 32px;
}

.page-btn {
    width: 40px;
    height: 40px;
    border: 1px solid #e0e0e0;
    background: #fff;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    color: #333;
    cursor: pointer;
    transition: all 0.3s ease;
}

.page-btn:hover {
    border-color: #1a1a1a;
    background: #f5f5f5;
}

.page-btn.active {
    background: #1a1a1a;
    color: #fff;
    border-color: #1a1a1a;
}

/* ===== EMPTY STATE ===== */
.empty-state-premium {
    text-align: center;
    padding: 60px 20px;
    background: #f8f9fa;
    border-radius: 16px;
}

.empty-icon-wrapper {
    width: 80px;
    height: 80px;
    margin: 0 auto 20px;
    background: #fff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    color: #ccc;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.empty-state-premium h4 {
    font-size: 22px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 8px;
}

.empty-state-premium p {
    color: #666;
    margin: 0;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .rating-overview-section {
        grid-template-columns: 1fr;
        gap: 24px;
        padding: 24px;
    }
    
    .rating-score-card {
        padding: 20px;
    }
    
    .score-main {
        font-size: 48px;
    }
    
    .rating-bar-item {
        grid-template-columns: 35px 1fr 35px;
        gap: 8px;
    }
    
    .review-item-premium {
        padding: 16px;
    }
    
    .review-top {
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
    
    .review-stars {
        font-size: 14px;
    }
    
    .review-img-item,
    .review-img-more {
        width: 70px;
        height: 70px;
    }
}
`;
document.head.appendChild(reviewsStyle);