<?php
?>
<style>
.footer {
    position: fixed;
    bottom: 0;
    left: 240px;
    width: calc(100% - 240px);
    height: 55px;
    background: #ffffff;
    border-top: 1px solid #e5e7eb;

    display: flex;
    justify-content: center;  
    align-items: center;

    font-size: 14px;
    transition: all 0.3s ease;
    z-index: 999;
    text-align: center;
}

body.toggle .footer {
    left: 0;
    width: 100%;
}

@media (max-width: 768px) {
    .footer {
        left: 0;
        width: 100%;
        height: auto;
        padding: 10px;
        flex-direction: column;
        gap: 5px;
    }
}
</style>
<footer class="footer">
  <div class="d-flex align-items-center">
    <strong>© <?= date('Y'); ?> MyTools</strong>
    <span class="text-muted ms-2">| Sistem Inventaris Alat</span>
  </div>
</footer>