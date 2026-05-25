<style>
    .details-container {
        max-width: 600px;
        margin: 50px auto;
        background: var(--card-bg);
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        border: 1px solid #1f2937;
    }
    .details-image {
        width: 100%;
        max-width: 300px;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .download-btn {
        display: inline-block;
        background: var(--primary);
        color: white;
        text-decoration: none;
        padding: 12px 30px;
        border-radius: 8px;
        font-weight: bold;
        margin-top: 20px;
        transition: 0.3s;
    }
    .download-btn:hover {
        background: var(--primary-hover);
    }
    .description {
        color: var(--text-muted);
        line-height: 1.6;
        margin: 20px 0;
    }
</style>

<div class="details-container">
    <img src="placeholder.jpg" alt="غلاف الكتاب" class="details-image">
    <h2>اسم الكتاب (مثال: كتاب الأضواء)</h2>
    <div class="tags">
        <span class="tag">أولى ثانوي</span>
        <span class="tag">لغة عربية</span>
    </div>
    <p class="description">
        هذا الوصف الخاص بالكتاب، يحتوي على ملخص سريع لمحتويات الكتاب والمقرر الدراسي الذي يغطيه.
    </p>
    <a href="link_to_pdf.pdf" class="download-btn" download>تحميل الكتاب الآن</a>
</div>
