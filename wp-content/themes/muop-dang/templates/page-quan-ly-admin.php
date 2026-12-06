<?php
/**
 * Template Name: Quản Trị Hệ Thống (Admin Portal) - Database Management Style
 * Dành riêng cho Quản Trị Viên (Admin)
 * Giao diện phân chia 2 cột: Cột trái (Logo + Menu chức năng), Cột phải (Tài khoản Admin, Toolbar tìm kiếm/thao tác, Bảng danh sách phân cấp CSDL, Footer)
 */
if (!defined('ABSPATH')) exit;

if (!is_user_logged_in() || (!current_user_can('administrator') && !current_user_can('manage_options') && !(function_exists('muop_is_admin') && muop_is_admin()))) {
    wp_redirect(home_url('/dang-nhap/?redirect_to=' . urlencode(home_url('/quan-ly-admin/'))));
    exit;
}

// Tắt hoàn toàn WordPress Admin Bar để không bị chiếm khoảng trống 32px ở đỉnh màn hình
show_admin_bar(false);

get_header();
?>
<style>
  *, *::before, *::after {
    box-sizing: border-box;
  }
  html, body, .admin-db-container, .admin-db-sidebar, .admin-db-main, .admin-db-content, .admin-db-footer, button, input, select, textarea, .badge, table, td, th {
    font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, 'Noto Sans', sans-serif !important;
  }
  .badge {
    text-transform: none !important;
    letter-spacing: 0 !important;
  }
  html, body {
    margin: 0 !important;
    padding: 0 !important;
    margin-top: 0 !important;
    padding-top: 0 !important;
    background-color: var(--bg-body, #f3f6f3) !important;
  }
  #wpadminbar {
    display: none !important;
    height: 0 !important;
  }
  .site-header, .site-footer {
    display: none !important;
    height: 0 !important;
    margin: 0 !important;
    padding: 0 !important;
  }
  .site-main, .site-main-admin {
    padding: 0 !important;
    padding-top: 0 !important;
    padding-bottom: 0 !important;
    margin: 0 !important;
    margin-top: 0 !important;
    margin-bottom: 0 !important;
    flex: 1 1 auto;
    min-height: 100vh;
  }
  .admin-db-container {
    margin: 0 !important;
    padding: 0 !important;
  }
  /* Compact single-line badges for status (Hình 1) */
  .db-status-badges {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 4px !important;
    white-space: nowrap !important;
    flex-wrap: nowrap !important;
  }
  .db-status-badges .badge,
  .badge-scheduled {
    white-space: nowrap !important;
    font-size: 11px !important;
    text-transform: none !important;
    letter-spacing: 0 !important;
    padding: 2.5px 7px !important;
    line-height: 1.25 !important;
    border-radius: 4px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 3px !important;
    flex-shrink: 0 !important;
  }

      /* =========================================================================
     CUSTOM STORY SELECTOR COMPONENT (THAY THẾ SELECT MẶC ĐỊNH CHO ĐẸP)
     ========================================================================= */
  .custom-story-select-container {
    position: relative;
    display: inline-block;
    min-width: 240px;
    max-width: 320px;
    width: 260px;
    font-family: inherit;
  }
  .custom-story-select-trigger {
    width: 100%;
    height: 36px;
    background: #ffffff;
    border: 1.5px solid var(--border-color);
    border-radius: 8px;
    padding: 0 10px;
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    user-select: none;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    box-sizing: border-box;
  }
  .custom-story-select-trigger:hover {
    border-color: var(--primary-green);
    background: #fbfdfb;
    box-shadow: 0 2px 6px rgba(22, 163, 74, 0.12);
  }
  .custom-story-select-container.open .custom-story-select-trigger {
    border-color: var(--primary-green);
    box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.16);
    background: #ffffff;
  }
  .story-trigger-icon {
    color: var(--primary-green);
    font-size: 13.5px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    width: 22px;
    height: 22px;
  }
  .story-trigger-icon img {
    width: 22px;
    height: 22px;
    border-radius: 4px;
    object-fit: cover;
    border: 1px solid rgba(0, 0, 0, 0.08);
  }
  .story-trigger-text {
    flex: 1 1 auto;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--text-color);
    text-align: left;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    min-width: 0;
    line-height: 1.3;
  }
  .story-trigger-clear {
    color: var(--text-muted);
    font-size: 11px;
    width: 18px;
    height: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.15s ease;
    flex-shrink: 0;
  }
  .story-trigger-clear:hover {
    background: #fee2e2;
    color: #dc2626;
  }
  .story-trigger-arrow {
    color: var(--text-muted);
    font-size: 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    flex-shrink: 0;
  }
  .custom-story-select-container.open .story-trigger-arrow {
    transform: rotate(180deg);
    color: var(--primary-green);
  }

  /* Dropdown Menu Popup */
  .custom-story-select-dropdown {
    position: absolute;
    top: calc(100% + 6px);
    left: 0;
    min-width: 340px;
    max-width: 440px;
    width: max-content;
    background: #ffffff;
    border: 1.5px solid var(--border-color);
    border-radius: 12px;
    box-shadow: 0 16px 36px rgba(15, 23, 42, 0.16), 0 4px 10px rgba(15, 23, 42, 0.06);
    z-index: 9999;
    display: none;
    flex-direction: column;
    overflow: hidden;
    animation: storyDropdownFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
  }
  @keyframes storyDropdownFadeIn {
    from {
      opacity: 0;
      transform: translateY(-6px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
  .custom-story-select-container.open .custom-story-select-dropdown {
    display: flex;
  }

  /* Search Header */
  .story-dropdown-search-wrap {
    position: relative;
    padding: 9px 10px;
    background: #f8fafc;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    align-items: center;
    box-sizing: border-box;
  }
  .story-dropdown-search-wrap .search-icon {
    position: absolute;
    left: 20px;
    font-size: 12px;
    color: var(--text-muted);
    pointer-events: none;
  }
  .story-dropdown-search-input {
    width: 100%;
    height: 34px;
    background: #ffffff;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    padding: 0 28px 0 32px;
    font-size: 12.5px;
    color: var(--text-color);
    outline: none;
    box-sizing: border-box;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .story-dropdown-search-input:focus {
    border-color: var(--primary-green);
    box-shadow: 0 0 0 2.5px rgba(34, 197, 94, 0.15);
  }
  .story-dropdown-search-clear {
    position: absolute;
    right: 18px;
    background: transparent;
    border: none;
    color: var(--text-muted);
    font-size: 13px;
    cursor: pointer;
    padding: 2px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
  .story-dropdown-search-clear:hover {
    color: #dc2626;
  }

  /* List Items */
  .story-dropdown-list {
    max-height: 290px;
    overflow-y: auto;
    padding: 6px;
    display: flex;
    flex-direction: column;
    gap: 3px;
    box-sizing: border-box;
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 transparent;
  }
  .story-dropdown-list::-webkit-scrollbar {
    width: 5px;
  }
  .story-dropdown-list::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
  }

  .story-dropdown-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 7px 10px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.15s ease;
    user-select: none;
    box-sizing: border-box;
  }
  .story-dropdown-item:hover {
    background: #f0fdf4;
  }
  .story-dropdown-item.active {
    background: #dcfce7;
  }

  .story-item-icon-box {
    width: 32px;
    height: 42px;
    border-radius: 5px;
    overflow: hidden;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-muted);
    font-size: 13px;
    flex-shrink: 0;
    border: 1px solid #e2e8f0;
  }
  .story-item-icon-box.all-stories {
    height: 32px;
    width: 32px;
    background: #ecfdf5;
    color: var(--primary-green);
    border-color: #a7f3d0;
    font-size: 14px;
  }
  .story-item-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  .story-item-content {
    flex: 1 1 auto;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 2px;
  }
  .story-item-title {
    font-size: 12.5px;
    font-weight: 600;
    color: #1e293b;
    line-height: 1.35;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    word-break: break-word;
  }
  .story-dropdown-item.active .story-item-title {
    color: #15803d;
    font-weight: 700;
  }
  .story-item-sub {
    font-size: 11px;
    color: var(--text-muted);
    display: flex;
    align-items: center;
    gap: 6px;
  }
  .story-id-tag {
    background: #f1f5f9;
    color: #64748b;
    font-size: 10px;
    font-weight: 600;
    padding: 1px 4px;
    border-radius: 3px;
  }
  .story-item-check {
    color: transparent;
    font-size: 13px;
    flex-shrink: 0;
    width: 18px;
    text-align: center;
    transition: color 0.15s ease;
  }
  .story-dropdown-item.active .story-item-check {
    color: var(--primary-green);
  }

  .story-dropdown-empty {
    padding: 24px 16px;
    text-align: center;
    color: var(--text-muted);
    font-size: 12px;
  }
  .story-dropdown-empty i {
    font-size: 24px;
    opacity: 0.35;
    margin-bottom: 6px;
    display: block;
  }

  /* Dropdown Footer */
  .story-dropdown-footer {
    padding: 7px 12px;
    background: #f8fafc;
    border-top: 1px solid var(--border-color);
    font-size: 11px;
    color: var(--text-muted);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .story-dropdown-footer strong {
    color: var(--primary-green);
  }
  .footer-hint {
    font-size: 10.5px;
    opacity: 0.8;
  }

  @media (max-width: 768px) {
    .custom-story-select-container {
      width: 100% !important;
      max-width: 100% !important;
      min-width: 0 !important;
    }
    .custom-story-select-trigger {
      height: 38px !important;
    }
    .custom-story-select-dropdown {
      width: 100% !important;
      min-width: 0 !important;
      max-width: 100% !important;
      left: 0 !important;
      right: 0 !important;
    }
    .story-dropdown-list {
      max-height: 250px !important;
    }
    .story-dropdown-item {
      padding: 9px 10px !important;
    }
    .reading-table-search-box {
      width: 100% !important;
    }
  }

/* =========================================================================
     CĂN CHỈNH MOBILE RESPONSIVE CHO 2 PHẦN THỐNG KÊ (HÌNH 1 & HÌNH 2)
     ========================================================================= */
  @media (max-width: 768px) {
    /* 0. 5 THẺ STAT TỔNG QUAN (HÌNH 1): TRÀN RA LUÔN, KHÔNG CẦN KHUNG */
    #admTabAnalytics .adm-stat-cards-grid {
      display: flex !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
      flex-wrap: nowrap !important;
      gap: 10px !important;
      margin-left: -12px !important;
      margin-right: -12px !important;
      padding: 4px 12px 12px 12px !important;
      scrollbar-width: none !important;
      width: calc(100% + 24px) !important;
      box-sizing: border-box !important;
      margin-bottom: 14px !important;
    }
    #admTabAnalytics .adm-stat-cards-grid::-webkit-scrollbar {
      display: none !important;
    }
    #admTabAnalytics .adm-stat-cards-grid > div {
      flex: 0 0 165px !important;
      min-width: 165px !important;
      max-width: 180px !important;
      border: none !important;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05) !important;
      padding: 12px 10px !important;
      border-radius: var(--radius-sm) !important;
      background: #ffffff !important;
      box-sizing: border-box !important;
    }
    #admTabAnalytics #statAnalyticsLiveOnlineCard {
      background: linear-gradient(135deg, #f0fdf4, #dcfce7) !important;
      border: none !important;
    }

    /* 1. Khung Card chứa Thống Kê: BỎ KHUNG, CHO TRÀN RA LUÔN */
    .aff-daily-card,
    .read-daily-card {
      border: none !important;
      background: transparent !important;
      box-shadow: none !important;
      padding: 4px 0 !important;
      margin-bottom: 16px !important;
      max-width: 100% !important;
      box-sizing: border-box !important;
    }
    /* 2. Tiêu đề và mô tả */
    .daily-section-title {
      font-size: 15px !important;
      line-height: 1.35 !important;
      word-break: break-word !important;
      display: flex !important;
      align-items: flex-start !important;
      gap: 6px !important;
    }
    .daily-section-title i {
      margin-top: 2px !important;
      flex-shrink: 0 !important;
    }
    .daily-section-desc {
      font-size: 11.5px !important;
      line-height: 1.4 !important;
      margin-top: 3px !important;
    }

    /* 3. Khung Header & Bộ lọc thời gian */
    .daily-filter-header {
      flex-direction: column !important;
      align-items: stretch !important;
      gap: 10px !important;
      padding-bottom: 12px !important;
      margin-bottom: 14px !important;
    }
    .daily-filter-controls-wrap {
      width: 100% !important;
      display: flex !important;
      flex-direction: column !important;
      gap: 8px !important;
    }
    .daily-filter-top-row {
      display: flex !important;
      align-items: center !important;
      gap: 8px !important;
      width: 100% !important;
    }
    .daily-date-input-wrap {
      flex: 1 1 auto !important;
      width: auto !important;
      box-sizing: border-box !important;
      height: 38px !important;
      padding: 0 10px !important;
      min-width: 0 !important;
    }
    .daily-date-input-wrap input[type="date"] {
      width: 100% !important;
      min-width: 0 !important;
      font-size: 13.5px !important;
      height: 100% !important;
    }
    .daily-refresh-btn {
      flex-shrink: 0 !important;
      width: 38px !important;
      height: 38px !important;
      padding: 0 !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      font-size: 14px !important;
      border-radius: var(--radius-sm) !important;
    }

    /* Nhóm nút chọn nhanh ngày: Thanh vuốt ngang mượt mà */
    .daily-quick-dates-bar {
      display: flex !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
      flex-wrap: nowrap !important;
      gap: 6px !important;
      width: 100% !important;
      padding-bottom: 4px !important;
      scrollbar-width: none !important;
    }
    .daily-quick-dates-bar::-webkit-scrollbar {
      display: none !important;
    }
    .daily-quick-dates-bar button {
      flex-shrink: 0 !important;
      white-space: nowrap !important;
      font-size: 11.5px !important;
      padding: 5px 12px !important;
      border-radius: 16px !important;
      height: 30px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
    }

    /* 4. Dòng trạng thái "Ngày đang xem" & badge */
    .daily-date-status-row {
      flex-direction: column !important;
      align-items: flex-start !important;
      gap: 5px !important;
      margin-bottom: 12px !important;
    }
    .daily-date-status-label {
      font-size: 12.5px !important;
      line-height: 1.35 !important;
    }
    .daily-date-status-badge {
      font-size: 10.5px !important;
      padding: 2px 6px !important;
      align-self: flex-start !important;
    }

    /* 5. KHUNG 4 THẺ KPI: 2 CỘT x 2 HÀNG CÂN ĐỐI (KHÔNG BỊ 3-1 HAY ÉP HẸP) */
    .aff-daily-kpi-grid,
    .read-daily-kpi-grid {
      display: grid !important;
      grid-template-columns: repeat(2, 1fr) !important;
      gap: 8px !important;
      width: 100% !important;
      box-sizing: border-box !important;
      margin-bottom: 16px !important;
    }
    .aff-daily-kpi-card,
    .read-daily-kpi-card {
      border: none !important;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04) !important;
      padding: 10px 6px !important;
      border-radius: var(--radius-sm) !important;
      box-sizing: border-box !important;
      display: flex !important;
      flex-direction: column !important;
      align-items: center !important;
      justify-content: center !important;
      text-align: center !important;
      min-width: 0 !important;
    }
    .daily-kpi-title {
      font-size: 11px !important;
      font-weight: 700 !important;
      line-height: 1.25 !important;
      margin-bottom: 3px !important;
      display: flex !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 4px !important;
      text-align: center !important;
      word-break: break-word !important;
    }
    .daily-kpi-number {
      font-size: 21px !important;
      font-weight: 800 !important;
      line-height: 1.2 !important;
      margin: 2px 0 3px 0 !important;
      text-align: center !important;
      display: block !important;
    }
    .daily-kpi-sub {
      font-size: 10px !important;
      line-height: 1.25 !important;
      text-align: center !important;
      word-break: break-word !important;
    }

    /* 6. Subtabs điều hướng (Từng Truyện / Từng Chương / Lịch Sử) */
    .read-daily-subtabs-toolbar {
      flex-direction: column !important;
      align-items: stretch !important;
      gap: 10px !important;
      border-bottom: 1.5px solid var(--border-color) !important;
      padding-bottom: 8px !important;
    }
    .read-daily-subtabs-group {
      display: flex !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
      flex-wrap: nowrap !important;
      gap: 6px !important;
      width: 100% !important;
      padding-bottom: 4px !important;
      scrollbar-width: none !important;
    }
    .read-daily-subtabs-group::-webkit-scrollbar {
      display: none !important;
    }
    .read-daily-subtabs-group .btn-subtab-reading {
      flex-shrink: 0 !important;
      white-space: nowrap !important;
      font-size: 11px !important;
      padding: 6px 10px !important;
      border-radius: var(--radius-sm) !important;
    }

    /* Bộ lọc truyện & ô tìm kiếm */
    .read-daily-filter-search-wrap {
      width: 100% !important;
      flex-direction: column !important;
      gap: 8px !important;
    }
    .read-daily-filter-search-wrap select,
    .read-daily-filter-search-wrap > div {
      width: 100% !important;
      max-width: 100% !important;
    }
    .read-daily-filter-search-wrap input {
      width: 100% !important;
      box-sizing: border-box !important;
      font-size: 12.5px !important;
      height: 36px !important;
    }

    /* 7. Bảng dữ liệu: Đảm bảo vuốt ngang mượt mà, không vỡ layout */
    .aff-daily-card .table-responsive,
    .read-daily-card .table-responsive {
      max-width: 100% !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
      box-sizing: border-box !important;
      border-radius: var(--radius-sm) !important;
    }
    .aff-daily-card .data-table,
    .read-daily-card .data-table {
      font-size: 12px !important;
      min-width: 580px !important;
    }
    .aff-daily-card .data-table th,
    .aff-daily-card .data-table td,
    .read-daily-card .data-table th,
    .read-daily-card .data-table td {
      padding: 6px 8px !important;
      white-space: nowrap !important;
    }

    /* 8. Bảng tích lũy toàn thời gian dưới đáy affiliate */
    .aff-alltime-strip {
      flex-direction: column !important;
      align-items: flex-start !important;
      gap: 8px !important;
    }
  }

  /* =========================================================================
     FIX MOBILE RESPONSIVE CHO QUẢN LÝ AUDIO, KHÁCH ĐỌC & DUNG LƯỢNG (HÌNH 4)
     ========================================================================= */
  @media (max-width: 768px) {
    .admin-db-main,
    .admin-db-content,
    .dash-tab-pane,
    .adm-subview-panel {
      max-width: 100vw !important;
      overflow-x: hidden !important;
      box-sizing: border-box !important;
      padding-left: 8px !important;
      padding-right: 8px !important;
    }

    /* Thanh toolbar bộ lọc: Co giãn 100% không tràn viền */
    .admin-table-toolbar {
      padding: 12px 10px !important;
      margin-bottom: 14px !important;
      box-sizing: border-box !important;
      max-width: 100% !important;
      width: 100% !important;
      overflow: hidden !important;
    }
    .admin-table-toolbar > div {
      flex-direction: column !important;
      align-items: stretch !important;
      gap: 12px !important;
      width: 100% !important;
      min-width: 0 !important;
    }

    #inputAudioDate,
    #inputVisitorDate {
      flex: 1 1 100% !important;
      width: 100% !important;
      max-width: 100% !important;
      box-sizing: border-box !important;
    }

    /* Nhóm nút chọn nhanh ngày: 2 cột gọn gàng trên mobile */
    #quickAudioDateButtons,
    #quickVisitorDateButtons {
      display: grid !important;
      grid-template-columns: repeat(2, 1fr) !important;
      gap: 6px !important;
      width: 100% !important;
      margin-top: 4px !important;
    }
    #quickAudioDateButtons button,
    #quickVisitorDateButtons button {
      width: 100% !important;
      padding: 6px 8px !important;
      font-size: 11.5px !important;
      text-align: center !important;
      justify-content: center !important;
      white-space: nowrap !important;
    }

    .admin-table-toolbar > div > div:nth-child(2) {
      width: 100% !important;
      min-width: 0 !important;
      max-width: 100% !important;
      flex-direction: column !important;
      align-items: stretch !important;
      gap: 8px !important;
    }
    .admin-table-toolbar > div > div:nth-child(2) > div:first-child {
      max-width: 100% !important;
      width: 100% !important;
      min-width: 0 !important;
    }
    #inputAudioSearch,
    #inputVisitorSearch {
      width: 100% !important;
      max-width: 100% !important;
      box-sizing: border-box !important;
    }

    .admin-table-toolbar .btn-audio-view,
    .admin-table-toolbar .btn-visitor-view {
      flex: 1 !important;
      text-align: center !important;
      justify-content: center !important;
      padding: 6px 8px !important;
      font-size: 11.5px !important;
    }
    .admin-table-toolbar > div > div:nth-child(2) > div:last-child {
      width: 100% !important;
      display: flex !important;
    }

    .db-table-scroll-controller {
      flex-direction: column !important;
      align-items: flex-start !important;
      gap: 8px !important;
      padding: 8px 10px !important;
      box-sizing: border-box !important;
      max-width: 100% !important;
      width: 100% !important;
    }
    .db-table-scroll-hint {
      font-size: 11.5px !important;
      line-height: 1.3 !important;
    }
    .db-table-scroll-btns {
      width: 100% !important;
      display: flex !important;
      justify-content: flex-end !important;
      gap: 6px !important;
    }
    .btn-table-scroll-nav {
      padding: 4px 10px !important;
      font-size: 11px !important;
    }

    .db-table-scroll-wrapper,
    .db-table-container,
    .table-responsive {
      max-width: 100% !important;
      width: 100% !important;
      box-sizing: border-box !important;
      overflow-x: auto !important;
      -webkit-overflow-scrolling: touch !important;
    }

    /* =========================================================================
       FIX MOBILE RESPONSIVE CHO QUẢN LÝ AUDIO, KHÁCH ĐỌC & DUNG LƯỢNG (HÌNH 1 & HÌNH 4)
       ========================================================================= */
    #admTabAudio,
    #admTabAudio .adm-subview-panel,
    #admTabAudio .db-table-scroll-wrapper,
    #admTabAudio .db-table-container,
    #admTabAudio .table-responsive,
    #admTabVisitors,
    #admTabVisitors .adm-subview-panel,
    #admTabVisitors .db-table-scroll-wrapper,
    #admTabVisitors .db-table-container,
    #admTabVisitors .table-responsive,
    #admTabStorage,
    #admTabStorage .adm-subview-panel,
    #admTabStorage .db-table-scroll-wrapper,
    #admTabStorage .db-table-container,
    #admTabStorage .table-responsive {
      max-width: 100% !important;
      width: 100% !important;
      box-sizing: border-box !important;
    }

    #audioLogsPaginationWrap,
    #visitorLogsPaginationWrap,
    .admin-pagination-wrap {
      flex-direction: column !important;
      align-items: center !important;
      justify-content: center !important;
      gap: 12px !important;
      width: 100% !important;
      max-width: 100% !important;
      box-sizing: border-box !important;
      padding: 10px 4px !important;
      margin-top: 14px !important;
    }

    #audioLogsPaginationInfo,
    #visitorLogsPaginationInfo {
      text-align: center !important;
      width: 100% !important;
      font-size: 12.5px !important;
      line-height: 1.4 !important;
    }

    #audioLogsPaginationBtns,
    #visitorLogsPaginationBtns {
      display: flex !important;
      flex-wrap: wrap !important;
      justify-content: center !important;
      align-items: center !important;
      gap: 5px !important;
      width: 100% !important;
      max-width: 100% !important;
      box-sizing: border-box !important;
    }

    #audioLogsPaginationBtns .btn,
    #audioLogsPaginationBtns button,
    #visitorLogsPaginationBtns .btn,
    #visitorLogsPaginationBtns button {
      padding: 4px 8px !important;
      font-size: 11.5px !important;
      min-width: 32px !important;
      height: 30px !important;
      display: inline-flex !important;
      align-items: center !important;
      justify-content: center !important;
      box-sizing: border-box !important;
      border-radius: 4px !important;
      white-space: nowrap !important;
      flex-shrink: 0 !important;
    }
  }
</style>
<?php

global $wpdb;

// 1. SYSTEM KPI STATS
$c_posts = wp_count_posts('truyen');
$total_stories = (int)($c_posts->publish ?? 0) + (int)($c_posts->pending ?? 0) + (int)($c_posts->draft ?? 0) + (int)($c_posts->future ?? 0);

// Users count by role
$user_counts = count_users();
$total_readers     = isset($user_counts['avail_roles']['doc_gia']) ? $user_counts['avail_roles']['doc_gia'] : 0;
$total_translators = isset($user_counts['avail_roles']['dich_gia']) ? $user_counts['avail_roles']['dich_gia'] : 0;
$total_admins      = isset($user_counts['avail_roles']['administrator']) ? $user_counts['avail_roles']['administrator'] : 1;

// Affiliate Click Stats
$shopee_clicks = (int) get_option('muop_shopee_clicks_count', 0);
$tiktok_clicks = (int) get_option('muop_tiktok_clicks_count', 0);

// Total Month Views
$current_month_str = date('Y-m');
$all_published_stories = get_posts(array(
    'post_type'      => 'truyen',
    'posts_per_page' => -1,
    'post_status'    => array('publish', 'pending', 'draft', 'future')
));

$total_month_views = 0;
$total_views_all = 0;
$adm_count_all = count($all_published_stories);
$adm_count_full = 0;
$adm_count_ongoing = 0;
$adm_count_nominated = 0;
$adm_count_not_nominated = 0;
$adm_count_visible = 0;
$adm_count_hidden = 0;
$adm_count_future = 0;

foreach ($all_published_stories as $st) {
    $v = (int) get_post_meta($st->ID, '_truyen_views', true);
    $total_views_all += $v;
    $vm = (int) get_post_meta($st->ID, '_truyen_views_' . $current_month_str, true);
    $total_month_views += ($vm ?: $v);

    $p_prog = get_post_meta($st->ID, '_truyen_status', true) ?: 'dang_ra';
    if ($p_prog === 'hoan_thanh') $adm_count_full++;
    else $adm_count_ongoing++;

    $p_nom = get_post_meta($st->ID, '_truyen_nominated', true) ?: 'none';
    if ($p_nom && $p_nom !== 'none') $adm_count_nominated++;
    else $adm_count_not_nominated++;

    if ($st->post_status === 'publish') $adm_count_visible++;
    elseif ($st->post_status === 'future') $adm_count_future++;
    else $adm_count_hidden++;
}

// Current URLs
$current_shopee_url      = get_option('muop_shopee_url', 'https://s.shopee.vn/4qG9lQO2rp');
$current_shopee_url_2    = get_option('muop_shopee_url_2', '');
$current_tiktok_url      = get_option('muop_tiktok_url', 'https://shop.tiktok.com/vn/pdp/1732477773040355077?_t=ZS-9AM5BidmKfQ');
$current_tiktok_cooldown = (int) get_option('muop_tiktok_cooldown_minutes', 7);
$salary_rate             = (int) get_option('muop_salary_rate', 8);

// Affiliate Recent Clicks
$table_clicks = $wpdb->prefix . 'affiliate_clicks';
$today_date_str = current_time('Y-m-d');

// Thống kê Lượt Click Hôm Nay theo cả 3 link
$today_clicks_row = $wpdb->get_row($wpdb->prepare(
    "SELECT 
        COUNT(*) as total_today,
        SUM(CASE WHEN link_type = 'shopee_1' OR (link_type = 'shopee' AND (url != %s OR %s = '')) THEN 1 ELSE 0 END) as shopee_1_today,
        SUM(CASE WHEN link_type = 'shopee_2' OR (link_type = 'shopee' AND url = %s AND %s != '') THEN 1 ELSE 0 END) as shopee_2_today,
        SUM(CASE WHEN link_type = 'tiktok' THEN 1 ELSE 0 END) as tiktok_today
    FROM {$wpdb->prefix}affiliate_clicks
    WHERE DATE(created_at) = %s",
    $current_shopee_url_2, $current_shopee_url_2, $current_shopee_url_2, $current_shopee_url_2, $today_date_str
));
$today_total_clicks    = (int) ($today_clicks_row->total_today ?? 0);
$today_shopee_1_clicks = (int) ($today_clicks_row->shopee_1_today ?? 0);
$today_shopee_2_clicks = (int) ($today_clicks_row->shopee_2_today ?? 0);
$today_tiktok_clicks   = (int) ($today_clicks_row->tiktok_today ?? 0);

// Thống kê Lượt Đọc Toàn Trang Hôm Nay
$table_vlogs_admin = $wpdb->prefix . 'muop_visitor_read_logs';
$today_reads_row = $wpdb->get_row($wpdb->prepare(
    "SELECT 
        COUNT(*) as total_reads,
        SUM(CASE WHEN chapter_id > 0 THEN 1 ELSE 0 END) as chapter_reads,
        SUM(CASE WHEN chapter_id = 0 THEN 1 ELSE 0 END) as intro_views,
        COUNT(DISTINCT ip_address) as unique_readers,
        COUNT(DISTINCT story_id) as total_stories
    FROM $table_vlogs_admin
    WHERE read_date = %s",
    $today_date_str
));
$today_site_total_reads   = (int) ($today_reads_row->total_reads ?? 0);
$today_site_chapter_reads = (int) ($today_reads_row->chapter_reads ?? 0);
$today_site_intro_views   = (int) ($today_reads_row->intro_views ?? 0);
$today_site_unique        = (int) ($today_reads_row->unique_readers ?? 0);
$recent_clicks = $wpdb->get_results("SELECT * FROM $table_clicks ORDER BY id DESC LIMIT 20");

// Pending Moderation Stories
$pending_stories = get_posts(array(
    'post_type'      => 'truyen',
    'post_status'    => 'pending',
    'posts_per_page' => -1
));

// All Users (up to 200 users)
$all_users = get_users(array('number' => 200, 'orderby' => 'registered', 'order' => 'DESC'));

// All Translators for Salary Breakdown
$translators = get_users(array('role' => 'dich_gia'));
if (empty($translators)) {
    $translators = get_users(array('role__in' => array('dich_gia', 'administrator')));
}

// All Genres
$all_genres = get_terms(array('taxonomy' => 'the_loai', 'hide_empty' => false));
if (is_wp_error($all_genres)) $all_genres = array();

// All Sensitive Words
$all_sensitive_words = function_exists('muop_get_sensitive_words') ? muop_get_sensitive_words() : array();

// All Teams
$all_teams = get_terms(array('taxonomy' => 'team_dich', 'hide_empty' => false));
if (is_wp_error($all_teams)) $all_teams = array();

// Precalculate team stats
$teams_data = array();
foreach ($all_teams as $tm) {
    $team_stories = get_posts(array(
        'post_type' => 'truyen',
        'posts_per_page' => -1,
        'tax_query' => array(
            array(
                'taxonomy' => 'team_dich',
                'field' => 'term_id',
                'terms' => $tm->term_id
            )
        )
    ));
    $tm_views = 0;
    $tm_chaps = 0;
    foreach ($team_stories as $ts) {
        $tm_views += (int) get_post_meta($ts->ID, '_truyen_views', true);
        $tm_chaps += count(muop_get_story_chapters($ts->ID));
    }
    $teams_data[] = array(
        'term_id' => $tm->term_id,
        'name' => $tm->name,
        'description' => $tm->description,
        'stories_count' => count($team_stories),
        'chapters_count' => $tm_chaps,
        'views' => $tm_views
    );
}
usort($teams_data, function($a, $b) {
    return $b['views'] - $a['views'];
});

// Top 10 Read Stories
$top_stories_sorted = $all_published_stories;
usort($top_stories_sorted, function($a, $b) {
    $va = (int) get_post_meta($a->ID, '_truyen_views', true);
    $vb = (int) get_post_meta($b->ID, '_truyen_views', true);
    return $vb - $va;
});
$top_10_stories = array_slice($top_stories_sorted, 0, 10);

// Translators analytics breakdown
$translator_stats = array();
foreach ($all_published_stories as $st) {
    $aid = $st->post_author;
    $aname = get_the_author_meta('display_name', $aid);
    if (!isset($translator_stats[$aid])) {
        $translator_stats[$aid] = array(
            'id' => $aid,
            'name' => $aname,
            'stories_count' => 0,
            'chapters_count' => 0,
            'total_views' => 0,
            'month_views' => 0,
        );
    }
    $translator_stats[$aid]['stories_count']++;
    $chaps = count(muop_get_story_chapters($st->ID));
    $translator_stats[$aid]['chapters_count'] += $chaps;
    $v = (int) get_post_meta($st->ID, '_truyen_views', true);
    $translator_stats[$aid]['total_views'] += $v;
    $vm = (int) get_post_meta($st->ID, '_truyen_views_' . $current_month_str, true);
    $translator_stats[$aid]['month_views'] += ($vm ?: $v);
}
uasort($translator_stats, function($a, $b) {
    return $b['total_views'] - $a['total_views'];
});

// Chapter Error Reports
$table_reports = $wpdb->prefix . 'muop_chapter_reports';
$all_reports = $wpdb->get_results("SELECT * FROM $table_reports ORDER BY id DESC LIMIT 50");
$pending_reports_count = (int) $wpdb->get_var("SELECT COUNT(*) FROM $table_reports WHERE status = 'pending'");

// Current logged in admin
$curr_admin = wp_get_current_user();
$admin_avatar_custom = get_user_meta($curr_admin->ID, 'muop_user_avatar', true);
$admin_avatar_custom = function_exists('muop_normalize_url') ? muop_normalize_url($admin_avatar_custom) : $admin_avatar_custom;
$preview_mode = isset($_COOKIE['muop_preview_mode']) ? sanitize_text_field($_COOKIE['muop_preview_mode']) : 'admin';
?>

<div class="admin-db-container" id="content">
    <div class="admin-db-layout">

        <!-- =========================================================================
             CỘT TRÁI: LOGO + TÊN & MENU CÁC CHỨC NĂNG (SIDEBAR)
             ========================================================================= -->
        <aside class="admin-db-sidebar" id="adminDbSidebar">
            <!-- 1. LOGO + TÊN HỆ THỐNG (HÌNH 2: CÓ NÚT ĐÓNG MENU TRÊN MOBILE) -->
            <div class="admin-db-brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="admin-db-brand-link" title="Về trang chủ">
                    <div class="admin-db-brand-avatar">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/logo-icon.png?v=' . (defined('MUOP_THEME_VERSION') ? MUOP_THEME_VERSION : '2.7.0')); ?>" alt="Logo Tiệm Trà Hoa Đào" class="admin-db-logo-img" />
                    </div>
                    <div class="admin-db-brand-text">
                        <div class="admin-db-brand-title">MƯỚP ĐẮNG</div>
                        <div class="admin-db-brand-subtitle">Quản Trị Cơ Sở Dữ Liệu</div>
                    </div>
                </a>
                <button type="button" class="btn-close-admin-sidebar" id="btnCloseAdminSidebar" title="Đóng menu" aria-label="Đóng menu">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- 2. MENU CÁC CHỨC NĂNG (VERTICAL NAVIGATION) -->
            <div class="admin-db-nav-heading">
                <span>DANH MỤC QUẢN TRỊ</span>
            </div>

            <nav class="admin-db-nav">
                <!-- 1. Thống kê & Phân tích (Lên đầu theo yêu cầu Hình 2) -->
                <button type="button" class="dash-tab-btn admin-nav-item active" data-tab="admTabAnalytics" id="navItemAnalytics">
                    <span class="nav-item-icon"><i class="fa-solid fa-chart-line" style="color: #0284c7;"></i></span>
                    <span class="nav-item-label">Thống kê & Phân tích</span>
                </button>

                <!-- 1.1 Quản lý khách đọc truyện (Mới) -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabVisitorLogs" id="navItemVisitorLogs">
                    <span class="nav-item-icon"><i class="fa-solid fa-users-viewfinder" style="color: #0284c7;"></i></span>
                    <span class="nav-item-label">Khách đọc truyện</span>
                    <span class="badge" id="badgeTodayReaders" style="font-size: 10px; padding: 2px 6px; margin-left: auto; background: #e0f2fe; color: #0284c7; font-weight: 700;">Hôm nay</span>
                </button>

                <!-- 1.2 Quản lý audio (Hình 4) -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabAudio" id="navItemAudio">
                    <span class="nav-item-icon"><i class="fa-solid fa-headphones" style="color: #0891b2;"></i></span>
                    <span class="nav-item-label">Quản lý audio</span>
                    <span class="badge" id="badgeTodayAudios" style="font-size: 10px; padding: 2px 6px; margin-left: auto; background: #ecfeff; color: #0891b2; font-weight: 700;">Audio</span>
                </button>

                <!-- 1.2b Cài đặt trang web (Hiệu ứng mùa lễ, Nhạc nền, Chữ chạy trang chủ) -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabSiteSettings" id="navItemSiteSettings">
                    <span class="nav-item-icon"><i class="fa-solid fa-sliders" style="color: var(--primary-green);"></i></span>
                    <span class="nav-item-label">Cài đặt trang web</span>
                </button>

                <!-- 1.3 Quản lý dung lượng hệ thống (Mới) -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabStorage" id="navItemStorage">
                    <span class="nav-item-icon"><i class="fa-solid fa-hard-drive" style="color: #0284c7;"></i></span>
                    <span class="nav-item-label">Quản lý dung lượng</span>
                    <span class="badge" id="badgeSidebarStorage" style="font-size: 10px; padding: 2px 6px; margin-left: auto; background: #e0f2fe; color: #0284c7; font-weight: 700;">Dung lượng</span>
                </button>

                <!-- 2. Quản lý truyện -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabStories" id="navItemStories">
                    <span class="nav-item-icon"><i class="fa-solid fa-book"></i></span>
                    <span class="nav-item-label">Quản lý truyện</span>
                </button>

                <!-- 3. Quản lý team dịch -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabTeams" id="navItemTeams">
                    <span class="nav-item-icon"><i class="fa-solid fa-people-group" style="color: #8b5cf6;"></i></span>
                    <span class="nav-item-label">Quản lý team dịch</span>
                </button>

                <!-- 4. Quản lý user -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabUsers" id="navItemUsers">
                    <span class="nav-item-icon"><i class="fa-solid fa-users"></i></span>
                    <span class="nav-item-label">Quản lý user</span>
                </button>

                <!-- 5. Thể loại truyện -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabGenres" id="navItemGenres">
                    <span class="nav-item-icon"><i class="fa-solid fa-tags"></i></span>
                    <span class="nav-item-label">Thể loại truyện</span>
                </button>

                <!-- 5.1 Quản lý từ nhạy cảm (Mới) -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabSensitiveWords" id="navItemSensitiveWords">
                    <span class="nav-item-icon"><i class="fa-solid fa-shield-halved" style="color: #ef4444;"></i></span>
                    <span class="nav-item-label">Từ nhạy cảm</span>
                </button>

                <!-- 6. Tách truyện tự động (Đã sắp xếp xuống dưới Thể loại truyện theo Hình 4) -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabSplitter" id="navItemSplitter">
                    <span class="nav-item-icon"><i class="fa-solid fa-scissors" style="color: #f59e0b;"></i></span>
                    <span class="nav-item-label">Tách truyện tự động</span>
                </button>

                <!-- 6.1 Công cụ lấy crawl tự động (Mới) -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabVivuCrawler" id="navItemVivuCrawler">
                    <span class="nav-item-icon"><i class="fa-solid fa-cloud-arrow-down" style="color: #0284c7;"></i></span>
                    <span class="nav-item-label">Công cụ lấy crawl tự động</span>
                </button>

                <!-- 7. Bình luận & Đánh giá -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabComments" id="navItemComments">
                    <span class="nav-item-icon"><i class="fa-solid fa-comments"></i></span>
                    <span class="nav-item-label">Bình luận & Đánh giá</span>
                </button>

                <!-- 8. Tiền lương dịch giả -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabSalaries" id="navItemSalaries">
                    <span class="nav-item-icon"><i class="fa-solid fa-hand-holding-dollar" style="color: #16a34a;"></i></span>
                    <span class="nav-item-label">Tiền lương dịch giả</span>
                </button>

                <!-- 9. Link Shopee & TikTok -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabAffiliate" id="navItemAffiliate">
                    <span class="nav-item-icon"><i class="fa-solid fa-bag-shopping" style="color: #ea580c;"></i></span>
                    <span class="nav-item-label">Link Shopee & TikTok</span>
                </button>

                <!-- 10. Báo lỗi chương -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabReports" id="navItemReports">
                    <span class="nav-item-icon"><i class="fa-solid fa-triangle-exclamation" style="color: #dc2626;"></i></span>
                    <span class="nav-item-label">Báo lỗi chương</span>
                </button>

                <!-- 11. Thông báo hệ thống -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabBroadcast" id="navItemBroadcast">
                    <span class="nav-item-icon"><i class="fa-solid fa-bullhorn" style="color: #2563eb;"></i></span>
                    <span class="nav-item-label">Thông báo hệ thống</span>
                </button>

                <!-- 12. Tính năng website & Cập nhật mới -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabFeatures" id="navItemFeatures">
                    <span class="nav-item-icon"><i class="fa-solid fa-wand-magic-sparkles" style="color: #8b5cf6;"></i></span>
                    <span class="nav-item-label">Tính năng & Cập nhật</span>
                    <span class="badge badge-green" style="font-size: 10px; padding: 2px 6px; margin-left: auto;">Mới</span>
                </button>

                <!-- 13. Thùng rác hệ thống (Lưu trữ 15 ngày) (Mới) -->
                <button type="button" class="dash-tab-btn admin-nav-item" data-tab="admTabTrash" id="navItemTrash">
                    <span class="nav-item-icon"><i class="fa-solid fa-trash-can" style="color: #ef4444;"></i></span>
                    <span class="nav-item-label">Thùng rác</span>
                    <span class="badge" id="badgeSidebarTrash" style="font-size: 10px; padding: 2px 6px; margin-left: auto; background: #fee2e2; color: #ef4444; font-weight: 700;">15 ngày</span>
                </button>
            </nav>
        </aside>

        <!-- Lớp phủ mờ (Backdrop) khi mở menu trên điện thoại -->
        <div id="adminSidebarBackdrop" class="admin-sidebar-backdrop"></div>

        <!-- =========================================================================
             CỘT PHẢI: KHU VỰC THAO TÁC CHÍNH (MAIN WORKSPACE)
             ========================================================================= -->
        <section class="admin-db-main" id="main">

            <!-- 1. TOP BAR: TÀI KHOẢN ADMIN & NÚT SÁNG TỐI (HÌNH 3: CĂN CHỈNH MOBILE & DROPDOWN MENU) -->
            <header class="admin-db-topbar">
                <div class="admin-db-topbar-left">
                    <!-- Hamburger button for Mobile Sidebar -->
                    <button type="button" class="btn-db-sidebar-toggle mobile-only" id="btnAdminDbSidebarToggle" aria-label="Mở Menu Chức Năng">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <!-- Breadcrumbs CSDL (Tối ưu hiển thị mobile) -->
                    <div class="admin-db-breadcrumbs">
                        <span class="db-crumb-root desktop-only"><i class="fa-solid fa-database"></i> Quản Trị Hệ Thống</span>
                        <i class="fa-solid fa-angle-right db-crumb-sep desktop-only"></i>
                        <span class="db-crumb-current" id="admActiveTabLabel">Thống kê & Phân tích</span>
                    </div>
                </div>

                <div class="admin-db-topbar-right">
                    <!-- Nút Thống Kê Người Đang Online Thời Gian Thực -->
                    <button type="button" class="btn-top-live-online card-open-realtime-modal" id="btnOpenRealtimeOnlineModal" onclick="window.muopOpenRealtimeOnlineModal && window.muopOpenRealtimeOnlineModal();" title="Bấm để xem danh sách khách đang truy cập web thời gian thực" style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: 20px; padding: 6px 14px; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: #166534; cursor: pointer; transition: all 0.2s ease;">
                        <span class="live-pulse-dot" style="width: 8px; height: 8px; border-radius: 50%; background: #22c55e; display: inline-block;"></span>
                        <span><strong id="topbarLiveOnlineCount" style="color: #15803d; font-size: 14px;">0</strong> online</span>
                    </button>

                    <!-- Nút Chuyển Đổi Sáng / Tối (Hình 3) -->
                    <button type="button" class="theme-toggle-btn admin-theme-toggle" aria-label="Đổi giao diện sáng tối" title="Đổi giao diện Sáng / Tối">
                        <i class="fa-solid fa-moon"></i>
                    </button>

                    <!-- Tài khoản Admin Card & Menu Dropdown (Hình 3: Trang chủ web, Đăng xuất) -->
                    <div class="admin-user-dropdown-wrap" id="adminUserDropdownWrap" style="position: relative;">
                        <div class="admin-db-account-card" id="btnAdminAccountDropdownTrigger" role="button" tabindex="0" title="Tùy chọn tài khoản" style="cursor: pointer; user-select: none;">
                            <div class="admin-db-account-avatar">
                                <?php if ($admin_avatar_custom) : ?>
                                    <img src="<?php echo esc_url($admin_avatar_custom); ?>" alt="Avatar Admin" />
                                <?php else : ?>
                                    <span><?php echo esc_html(strtoupper(substr($curr_admin->display_name, 0, 1))); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="admin-db-account-meta desktop-only">
                                <div class="admin-db-account-name"><?php echo esc_html($curr_admin->display_name); ?></div>
                                <div class="admin-db-account-badge">
                                    <i class="fa-solid fa-shield-halved"></i> Quản Trị Viên
                                </div>
                            </div>
                            <i class="fa-solid fa-chevron-down admin-account-caret" style="font-size: 11px; margin-left: 4px; color: var(--text-muted); transition: transform 0.2s ease;"></i>
                        </div>

                        <!-- Dropdown Menu: Trang chủ web & Đăng xuất (Hình 3) -->
                        <div class="admin-user-menu-dropdown" id="adminUserMenuDropdown">
                            <div class="admin-user-dropdown-header">
                                <div style="font-weight: 700; font-size: 13.5px; color: var(--text-main);"><?php echo esc_html($curr_admin->display_name); ?></div>
                                <div style="font-size: 11.5px; color: var(--primary-green); font-weight: 600; margin-top: 2px;">
                                    <i class="fa-solid fa-shield-halved"></i> Quản Trị Viên
                                </div>
                            </div>
                            <div class="admin-user-menu-item card-open-realtime-modal" onclick="window.muopOpenRealtimeOnlineModal && window.muopOpenRealtimeOnlineModal();" style="cursor: pointer; background: #f0fdf4; border: 1px solid #dcfce7; border-radius: 6px; margin: 4px 8px; padding: 7px 10px; display: flex; align-items: center; justify-content: space-between;">
                                <div style="display: flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: #166534;">
                                    <span class="live-pulse-dot" style="width: 7px; height: 7px; border-radius: 50%; background: #22c55e; display: inline-block;"></span>
                                    <span>Đang online:</span>
                                </div>
                                <span class="badge" style="background: #16a34a; color: #fff; font-size: 11px; font-weight: 800; padding: 1px 7px; border-radius: 10px;"><strong id="userDropdownLiveOnlineCount">0</strong></span>
                            </div>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="admin-user-menu-item">
                                <i class="fa-solid fa-house" style="color: var(--primary-green);"></i>
                                <span>Trang chủ web</span>
                            </a>
                            <div class="admin-user-dropdown-divider"></div>
                            <a href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>" class="admin-user-menu-item item-danger">
                                <i class="fa-solid fa-right-from-bracket" style="color: #dc2626;"></i>
                                <span>Đăng xuất</span>
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- 2. TOOLBAR: HIỂN THỊ CÁC PHẦN NHẬP, THAO TÁC, HOẶC TÌM KIẾM -->
            <div class="admin-db-toolbar" id="adminDbToolbar">
                <!-- Toolbar cho Quản lý truyện -->
                <div class="admin-toolbar-group" id="toolbarGroupStories" style="display: none;">
                    <div class="toolbar-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="admStorySearchInput" class="form-input" placeholder="Tìm kiếm tên truyện, tác giả, nhóm dịch..." />
                    </div>
                    <div class="toolbar-filter-box">
                        <select id="admStoryQuickFilter" class="form-input" style="min-width: 260px; font-weight: 600; color: var(--primary-green); cursor: pointer;" title="Lọc danh sách truyện nhanh">
                            <option value="all">⚡ Tất cả truyện (<?php echo $adm_count_all; ?>)</option>
                            <option value="future">⏰ Đang hẹn giờ (<?php echo $adm_count_future; ?>)</option>
                            <option value="hot">🔥 Nhiều lượt xem nhất (Truyện hot)</option>
                            <option value="newest">✨ Đăng mới nhất (Truyện mới)</option>
                            <option value="full">✅ Đã hoàn thành (Truyện full - <?php echo $adm_count_full; ?>)</option>
                            <option value="ongoing">⏳ Chưa full (Đang ra - <?php echo $adm_count_ongoing; ?>)</option>
                            <option value="nominated">⭐ Được đề cử (<?php echo $adm_count_nominated; ?>)</option>
                            <option value="not_nominated">⚪ Không được đề cử (<?php echo $adm_count_not_nominated; ?>)</option>
                            <option value="visible">🌐 Đang hiển thị (<?php echo $adm_count_visible; ?>)</option>
                            <option value="hidden">👁️‍🗨️ Đã ẩn (<?php echo $adm_count_hidden; ?>)</option>
                        </select>
                    </div>
                    <div class="toolbar-actions">
                        <a href="<?php echo esc_url(home_url('/dang-truyen/')); ?>" class="btn btn-primary btn-sm">
                            <i class="fa-solid fa-plus-circle"></i> Đăng Truyện Mới
                        </a>
                    </div>
                </div>

                <!-- Toolbar cho Quản lý User -->
                <div class="admin-toolbar-group" id="toolbarGroupUsers" style="display: none;">
                    <div class="toolbar-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="admUserSearchInput" class="form-input" placeholder="Tìm kiếm theo tên hiển thị, username, email..." />
                    </div>
                    <div class="toolbar-filter-box">
                        <select id="admUserRoleFilter" class="form-input">
                            <option value="">Tất cả vai trò</option>
                            <option value="doc_gia">Độc Giả</option>
                            <option value="dich_gia">Dịch Giả</option>
                            <option value="administrator">Quản Trị Viên</option>
                        </select>
                    </div>
                    <div class="toolbar-actions">
                        <button type="button" class="btn btn-primary btn-sm" id="btnToggleCreateUserBox">
                            <i class="fa-solid fa-user-plus"></i> Thêm Người Dùng
                        </button>
                    </div>
                </div>

                <!-- Toolbar cho Thể Loại -->
                <div class="admin-toolbar-group" id="toolbarGroupGenres" style="display: none;">
                    <div class="toolbar-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="admGenreSearchInput" class="form-input" placeholder="Tìm kiếm nhanh tên thể loại..." />
                    </div>
                    <div class="toolbar-actions">
                        <button type="button" class="btn btn-primary btn-sm" id="admBtnToggleAddGenre">
                            <i class="fa-solid fa-plus"></i> Thêm Thể Loại Mới
                        </button>
                    </div>
                </div>

                <!-- Toolbar cho Quản lý Team Dịch -->
                <div class="admin-toolbar-group" id="toolbarGroupTeams" style="display: none;">
                    <div class="toolbar-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="text" id="admTeamSearchInput" class="form-input" placeholder="Tìm kiếm nhanh nhóm dịch..." />
                    </div>
                    <div class="toolbar-actions">
                        <button type="button" class="btn btn-primary btn-sm" id="btnToggleCreateTeamBox">
                            <i class="fa-solid fa-plus"></i> Tạo Nhóm Dịch Mới
                        </button>
                    </div>
                </div>

                <!-- Toolbar cho Tách Truyện Tự Động -->
                <div class="admin-toolbar-group" id="toolbarGroupSplitter" style="display: none;">
                    <div class="toolbar-generic-status">
                        <i class="fa-solid fa-scissors" style="color: var(--primary-green);"></i>
                        <span>Công cụ tự động cắt và tách file truyện thành các chương nhỏ ~2,500 từ chuẩn xác dấu câu.</span>
                    </div>
                </div>

                <!-- Toolbar cho Công cụ lấy crawl tự động -->
                <div class="admin-toolbar-group" id="toolbarGroupVivuCrawler" style="display: none;">
                    <div class="toolbar-generic-status">
                        <i class="fa-solid fa-cloud-arrow-down" style="color: #0284c7;"></i>
                        <span>Công cụ lấy crawl tự động từ vivutruyen.net, trích xuất đầy đủ thông tin, văn án và các chương.</span>
                    </div>
                </div>

                <!-- Toolbar cho Thống Kê & Phân Tích (Mặc định hiển thị tab đầu tiên) -->
                <div class="admin-toolbar-group" id="toolbarGroupAnalytics">
                    <div class="toolbar-generic-status">
                        <i class="fa-solid fa-chart-line" style="color: var(--primary-green);"></i>
                        <span>Báo cáo thống kê toàn diện lượt đọc web và phân tích hiệu suất theo từng dịch giả, nhóm dịch.</span>
                    </div>
                </div>

                <!-- Toolbar Chung cho các tab khác -->
                <div class="admin-toolbar-group" id="toolbarGroupGeneric" style="display: none;">
                    <div class="toolbar-generic-status">
                        <i class="fa-solid fa-circle-info" style="color: var(--primary-green);"></i>
                        <span id="admGenericToolbarText">Quản lý và cập nhật cấu hình hệ thống thời gian thực.</span>
                    </div>
                </div>
            </div>

            <!-- 3. PHẦN HIỂN THỊ LÀ CÁC BẢNG DANH SÁCH & MASTER-DETAIL VIEWS -->
            <div class="admin-db-content">

                <!-- =================================================================
                     TAB: QUẢN LÝ TRUYỆN (MASTER LIST + HIERARCHICAL DETAIL VIEW)
                     ================================================================= -->
                <section id="admTabStories" class="dash-tab-pane">

                    <!-- STATE 1: BẢNG DANH SÁCH TẤT CẢ CÁC TRUYỆN (MASTER LIST) -->
                    <div id="admStoryMasterView" class="adm-subview-panel">
                        <!-- Thông báo truyện chờ duyệt -->
                        <?php if (!empty($pending_stories)) : ?>
                            <div class="admin-db-alert alert-pending-stories">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                                <span>Hiện có <strong><?php echo count($pending_stories); ?></strong> bộ truyện mới từ dịch giả đang chờ bạn kiểm duyệt và kích hoạt!</span>
                            </div>
                        <?php endif; ?>

                        <?php
                        $adm_count_all = count($all_published_stories);
                        $adm_count_full = 0;
                        $adm_count_ongoing = 0;
                        $adm_count_nominated = 0;
                        $adm_count_not_nominated = 0;
                        $adm_count_visible = 0;
                        $adm_count_hidden = 0;
                        $adm_count_future = 0;

                        foreach ($all_published_stories as $st_cnt) {
                            $p_prog = get_post_meta($st_cnt->ID, '_truyen_status', true) ?: 'dang_ra';
                            if ($p_prog === 'hoan_thanh') $adm_count_full++;
                            else $adm_count_ongoing++;

                            $p_nom = get_post_meta($st_cnt->ID, '_truyen_nominated', true) ?: 'none';
                            if ($p_nom && $p_nom !== 'none') $adm_count_nominated++;
                            else $adm_count_not_nominated++;

                            if ($st_cnt->post_status === 'publish') $adm_count_visible++;
                            elseif ($st_cnt->post_status === 'future') $adm_count_future++;
                            else $adm_count_hidden++;
                        }
                        ?>

                        <!-- Thanh Lọc Truyện Nhanh (Pills Bar) -->
                        <div class="adm-story-filter-bar">
                            <div class="adm-story-filter-pills" id="admStoryFilterPills">
                                <button type="button" class="btn-story-filter-pill active" data-filter="all">
                                    <i class="fa-solid fa-layer-group"></i> Tất cả (<?php echo $adm_count_all; ?>)
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-filter="future" title="Lọc truyện đang hẹn giờ đăng">
                                    <i class="fa-solid fa-clock-rotate-left" style="color: #8b5cf6;"></i> Đang hẹn giờ (<?php echo $adm_count_future; ?>)
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-filter="hot" title="Lọc truyện nhiều lượt xem nhất">
                                    <i class="fa-solid fa-fire" style="color: #ef4444;"></i> Nhiều view nhất (Hot)
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-filter="newest" title="Lọc truyện được đăng mới nhất">
                                    <i class="fa-solid fa-sparkles" style="color: #3b82f6;"></i> Mới nhất
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-filter="full" title="Truyện đã hoàn thành (Full)">
                                    <i class="fa-solid fa-circle-check" style="color: #10b981;"></i> Đã full (<?php echo $adm_count_full; ?>)
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-filter="ongoing" title="Truyện chưa hoàn thành (Đang ra)">
                                    <i class="fa-solid fa-clock-rotate-left" style="color: #f59e0b;"></i> Chưa full (<?php echo $adm_count_ongoing; ?>)
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-filter="nominated" title="Truyện được đề cử">
                                    <i class="fa-solid fa-star" style="color: #eab308;"></i> Được đề cử (<?php echo $adm_count_nominated; ?>)
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-filter="not_nominated" title="Truyện không được đề cử">
                                    <i class="fa-regular fa-star" style="color: #94a3b8;"></i> Không đề cử (<?php echo $adm_count_not_nominated; ?>)
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-filter="visible" title="Truyện đang hiển thị công khai">
                                    <i class="fa-solid fa-eye" style="color: #059669;"></i> Đang hiển thị (<?php echo $adm_count_visible; ?>)
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-filter="hidden" title="Truyện đã ẩn hoặc bản nháp">
                                    <i class="fa-solid fa-eye-slash" style="color: #dc2626;"></i> Đã ẩn (<?php echo $adm_count_hidden; ?>)
                                </button>
                            </div>
                            <div class="adm-filter-stats">
                                Hiển thị: <strong id="admStoryVisibleCount" style="color: var(--primary-green); font-size: 14px;"><?php echo $adm_count_all; ?></strong> / <?php echo $adm_count_all; ?> truyện
                            </div>
                        </div>

                        <!-- Bảng Dữ Liệu Tất Cả Các Truyện (Hình 5: STT, ID, tách Team & Người đăng, bỏ icon chương & chi tiết) -->
                        <div class="table-responsive db-table-container">
                            <table class="data-table db-data-table" id="tableAdminStories">
                                <thead>
                                    <tr>
                                        <th style="width: 45px; text-align: center;">STT</th>
                                        <th style="width: 65px; text-align: center;">ID</th>
                                        <th style="width: 48px; text-align: center;">Bìa</th>
                                        <th>Tên Truyện</th>
                                        <th>Team Dịch</th>
                                        <th>Người Đăng</th>
                                        <th style="min-width: 140px; text-align: center; white-space: nowrap;">Trạng Thái</th>
                                        <th style="text-align: center; white-space: nowrap;">Số Chương</th>
                                        <th style="text-align: center; white-space: nowrap;">Lượt Xem</th>
                                        <th style="text-align: center; white-space: nowrap;">Đề Cử</th>
                                        <th style="text-align: center; white-space: nowrap;">Dung Lượng</th>
                                        <th style="width: 130px; text-align: center; white-space: nowrap;">Hành Động CSDL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $stt = 1;
                                    foreach ($all_published_stories as $st) : 
                                        $st_author   = get_the_author_meta('display_name', $st->post_author);
                                        $st_views    = muop_get_story_views($st->ID);
                                        $st_nominate = get_post_meta($st->ID, '_truyen_nominated', true) ?: 'none';
                                        $st_chaps    = count(muop_get_story_chapters($st->ID));
                                        $st_team     = get_post_meta($st->ID, '_truyen_team', true);
                                        if (empty($st_team)) {
                                            $st_team = get_post_meta($st->ID, '_truyen_dich_gia', true);
                                        }
                                        if (empty($st_team)) {
                                            $team_terms = wp_get_post_terms($st->ID, 'team_dich');
                                            $st_team = !empty($team_terms) ? $team_terms[0]->name : '';
                                        }
                                        if (empty($st_team)) {
                                            $st_team = 'Tiệm Trà Hoa Đào';
                                        }

                                        // URL trang team dịch
                                        $st_team_url = '';
                                        $team_terms = get_the_terms($st->ID, 'team_dich');
                                        if (!empty($team_terms) && !is_wp_error($team_terms)) {
                                            $st_team_url = get_term_link($team_terms[0]);
                                        } else if (!empty($st_team)) {
                                            $found_term = get_term_by('name', $st_team, 'team_dich');
                                            if ($found_term && !is_wp_error($found_term)) {
                                                $st_team_url = get_term_link($found_term);
                                            } else {
                                                $found_slug = get_term_by('slug', sanitize_title($st_team), 'team_dich');
                                                if ($found_slug && !is_wp_error($found_slug)) {
                                                    $st_team_url = get_term_link($found_slug);
                                                } else {
                                                    $st_team_url = home_url('/team-dich/' . sanitize_title($st_team) . '/');
                                                }
                                            }
                                        }

                                        $st_thumb = get_the_post_thumbnail_url($st->ID, 'thumbnail');
                                        $st_progress = get_post_meta($st->ID, '_truyen_status', true) ?: 'dang_ra';
                                    ?>
                                        <tr class="adm-story-row" 
                                            data-story-id="<?php echo $st->ID; ?>"
                                            data-title="<?php echo esc_attr(mb_strtolower($st->post_title, 'UTF-8')); ?>"
                                            data-team="<?php echo esc_attr(mb_strtolower($st_team, 'UTF-8')); ?>"
                                            data-author="<?php echo esc_attr(mb_strtolower($st_author, 'UTF-8')); ?>"
                                            data-status="<?php echo esc_attr($st->post_status); ?>"
                                            data-progress="<?php echo esc_attr($st_progress); ?>"
                                            data-views="<?php echo (int) $st_views; ?>"
                                            data-date="<?php echo strtotime($st->post_date); ?>"
                                            data-nominate="<?php echo esc_attr($st_nominate); ?>"
                                            data-index="<?php echo $stt; ?>">
                                            
                                            <!-- Cột STT (Hình 5) -->
                                            <td style="text-align: center; font-weight: 600; color: #64748b;"><?php echo $stt++; ?></td>

                                            <!-- Cột ID (Hình 5) -->
                                            <td style="text-align: center; font-family: monospace; font-weight: 700; color: #0284c7;">#<?php echo $st->ID; ?></td>

                                            <!-- Cột Bìa -->
                                            <td style="text-align: center;">
                                                <div class="db-thumb-box">
                                                    <?php if ($st_thumb) : ?>
                                                        <img src="<?php echo esc_url($st_thumb); ?>" alt="Bìa" class="db-thumb-img" />
                                                    <?php else : ?>
                                                        <div class="db-thumb-placeholder"><i class="fa-solid fa-book"></i></div>
                                                    <?php endif; ?>
                                                </div>
                                            </td>

                                            <!-- Cột Tên Truyện (Click để xem chi tiết CSDL) -->
                                            <td>
                                                <div class="db-story-title-cell">
                                                    <a href="javascript:void(0)" class="db-story-clickable btn-open-story-details" data-story-id="<?php echo $st->ID; ?>" title="Xem chi tiết phân cấp của truyện">
                                                        <?php echo esc_html($st->post_title); ?>
                                                    </a>
                                                </div>
                                            </td>

                                            <!-- Cột Team Dịch (Hình 5: Có liên kết với trang của team dịch đó) -->
                                            <td>
                                                <div class="db-team-name">
                                                    <?php if (!empty($st_team_url) && !is_wp_error($st_team_url)) : ?>
                                                        <a href="<?php echo esc_url($st_team_url); ?>" target="_blank" class="db-team-link" title="Xem trang team dịch: <?php echo esc_attr($st_team); ?>">
                                                            <i class="fa-solid fa-users" style="font-size: 11px; margin-right: 4px; color: #8b5cf6;"></i><span><?php echo esc_html($st_team); ?></span>
                                                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size: 10px; opacity: 0.6; margin-left: 3px;"></i>
                                                        </a>
                                                    <?php else : ?>
                                                        <span style="color: var(--text-color);"><i class="fa-solid fa-users" style="font-size: 11px; margin-right: 4px; color: #8b5cf6;"></i><?php echo esc_html($st_team); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>

                                            <!-- Cột Người Đăng (Hình 5) -->
                                            <td>
                                                <div class="db-author-name"><i class="fa-solid fa-user-pen" style="color: #64748b; margin-right: 4px; font-size: 11px;"></i> <?php echo esc_html($st_author); ?></div>
                                            </td>

                                            <!-- Cột Trạng Thái (Hình 1: Chữ nhỏ 1 xíu để nằm cùng 1 hàng) -->
                                            <td style="text-align: center; white-space: nowrap;">
                                                <div class="db-status-badges" style="display: flex; align-items: center; justify-content: center; gap: 4px; flex-wrap: nowrap; white-space: nowrap;">
                                                    <?php if ($st->post_status === 'publish') : ?>
                                                        <span class="badge badge-approved" style="white-space: nowrap !important; font-size: 11px !important; text-transform: none !important; letter-spacing: 0 !important; padding: 2.5px 7px !important; line-height: 1.25 !important; border-radius: 4px !important; display: inline-flex !important; align-items: center !important; gap: 3px !important;"><i class="fa-solid fa-check"></i> Hiển thị</span>
                                                    <?php elseif ($st->post_status === 'future') : 
                                                        $adm_sched_time = get_post_meta($st->ID, '_truyen_scheduled_time', true) ?: $st->post_date;
                                                        $adm_sched_ts   = strtotime($adm_sched_time);
                                                        $adm_sched_fmt  = muop_format_datetime($adm_sched_time, 'H:i - d/m/Y');
                                                    ?>
                                                        <span class="badge badge-scheduled btn-show-scheduled-popup" 
                                                              data-story-id="<?php echo $st->ID; ?>" 
                                                              data-story-title="<?php echo esc_attr($st->post_title); ?>" 
                                                              data-scheduled-time="<?php echo esc_attr($adm_sched_time); ?>" 
                                                              data-scheduled-formatted="<?php echo esc_attr($adm_sched_fmt); ?>" 
                                                              onclick="if(window.muopOpenScheduleModal){window.muopOpenScheduleModal(<?php echo $st->ID; ?>, '<?php echo esc_js($st->post_title); ?>', '<?php echo esc_js($adm_sched_time); ?>', '<?php echo esc_js($adm_sched_fmt); ?>'); return false;}"
                                                              style="cursor: pointer; white-space: nowrap !important; font-size: 11px !important; text-transform: none !important; letter-spacing: 0 !important; padding: 2.5px 7px !important; line-height: 1.25 !important; border-radius: 4px !important; display: inline-flex !important; align-items: center !important; gap: 3px !important;"
                                                              title="Nhấn để xem thời gian đã lên lịch">
                                                            <i class="fa-solid fa-clock-rotate-left"></i> Đã hẹn giờ
                                                        </span>
                                                    <?php elseif ($st->post_status === 'pending') : ?>
                                                        <span class="badge badge-hot" style="white-space: nowrap !important; font-size: 11px !important; text-transform: none !important; letter-spacing: 0 !important; padding: 2.5px 7px !important; line-height: 1.25 !important; border-radius: 4px !important; display: inline-flex !important; align-items: center !important; gap: 3px !important;"><i class="fa-solid fa-clock"></i> Chờ duyệt</span>
                                                    <?php else : ?>
                                                        <span class="badge" style="background: #fee2e2; color: #dc2626; white-space: nowrap !important; font-size: 11px !important; text-transform: none !important; letter-spacing: 0 !important; padding: 2.5px 7px !important; line-height: 1.25 !important; border-radius: 4px !important; display: inline-flex !important; align-items: center !important; gap: 3px !important;"><i class="fa-solid fa-eye-slash"></i> Đang ẩn</span>
                                                    <?php endif; ?>

                                                    <span class="badge <?php echo ($st_progress === 'hoan_thanh') ? 'badge-full' : 'badge-green'; ?> btn-table-change-status" data-story-id="<?php echo $st->ID; ?>" data-current-status="<?php echo esc_attr($st_progress); ?>" style="white-space: nowrap !important; font-size: 11px !important; text-transform: none !important; letter-spacing: 0 !important; padding: 2.5px 7px !important; line-height: 1.25 !important; border-radius: 4px !important; display: inline-flex !important; align-items: center !important; gap: 3px !important;" title="Đổi trạng thái Đang ra / Full">
                                                        <i class="fa-solid <?php echo ($st_progress === 'hoan_thanh') ? 'fa-check' : 'fa-arrows-rotate'; ?>"></i>
                                                        <span class="table-status-text"><?php echo ($st_progress === 'hoan_thanh') ? 'Full' : 'Đang ra'; ?></span>
                                                    </span>
                                                </div>
                                            </td>

                                            <!-- Cột Số Chương (Hình 5: Bỏ icon) -->
                                            <td>
                                                <button type="button" class="db-btn-chapter-count btn-open-story-details" data-story-id="<?php echo $st->ID; ?>" title="Xem danh sách các chương">
                                                    <strong><?php echo $st_chaps; ?></strong> chương
                                                </button>
                                            </td>

                                            <!-- Cột Lượt Xem -->
                                            <td>
                                                <span class="db-views-count"><i class="fa-solid fa-eye"></i> <?php echo number_format($st_views); ?></span>
                                            </td>

                                            <!-- Cột Đề Cử -->
                                            <td>
                                                <select class="form-input btn-admin-action-nominate db-nominate-select" onchange="jQuery(this).trigger('change_nominate', [<?php echo $st->ID; ?>, this.value]);">
                                                    <option value="none" <?php selected($st_nominate, 'none'); ?>>Không</option>
                                                    <option value="day" <?php selected($st_nominate, 'day'); ?>>Đề cử Ngày</option>
                                                    <option value="week" <?php selected($st_nominate, 'week'); ?>>Đề cử Tuần</option>
                                                    <option value="month" <?php selected($st_nominate, 'month'); ?>>Đề cử Tháng</option>
                                                </select>
                                            </td>

                                            <!-- Cột Dung Lượng (Mới) -->
                                            <td style="text-align: center; white-space: nowrap;">
                                                <button type="button" class="btn btn-outline btn-xs btn-open-story-storage-quick" data-story-id="<?php echo $st->ID; ?>" style="color: #0284c7; border-color: #bae6fd; background: #f0f9ff; font-weight: 700; font-family: monospace; display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px; border-radius: 6px;" title="Bấm để xem dung lượng truyện & chi tiết từng chương">
                                                    <i class="fa-solid fa-hard-drive"></i>
                                                    <span>Chi tiết</span>
                                                </button>
                                            </td>

                                            <!-- Cột Hành Động (Hình 1: Dấu 3 chấm dọc với 7 chức năng popup) -->
                                            <td style="text-align: center;">
                                                <div class="db-row-actions" style="justify-content: center;">
                                                    <div class="story-actions-dropdown">
                                                        <button type="button" class="btn-story-dropdown-trigger" title="Tác vụ truyện" data-story-id="<?php echo $st->ID; ?>" data-story-title="<?php echo esc_attr($st->post_title); ?>" data-post-status="<?php echo esc_attr($st->post_status); ?>">
                                                            <i class="fa-solid fa-ellipsis-vertical"></i>
                                                        </button>
                                                        <div class="story-dropdown-menu">
                                                            <?php if ($st->post_status === 'future') : ?>
                                                                <!-- Xem giờ đã hẹn (Hình 2: hiển thị khi truyện đã lên lịch) -->
                                                                <button type="button" class="story-dropdown-item btn-show-scheduled-popup" 
                                                                        data-story-id="<?php echo $st->ID; ?>" 
                                                                        data-story-title="<?php echo esc_attr($st->post_title); ?>" 
                                                                        data-scheduled-time="<?php echo esc_attr($adm_sched_time); ?>" 
                                                                        data-scheduled-formatted="<?php echo esc_attr($adm_sched_fmt); ?>"
                                                                        onclick="if(window.muopOpenScheduleModal){window.muopOpenScheduleModal(<?php echo $st->ID; ?>, '<?php echo esc_js($st->post_title); ?>', '<?php echo esc_js($adm_sched_time); ?>', '<?php echo esc_js($adm_sched_fmt); ?>'); return false;}">
                                                                    <i class="fa-solid fa-clock-rotate-left" style="color: #8b5cf6;"></i> Xem giờ đã hẹn
                                                                </button>
                                                                <button type="button" class="story-dropdown-item btn-publish-draft" data-story-id="<?php echo $st->ID; ?>">
                                                                    <i class="fa-solid fa-bolt" style="color: #2E7D32;"></i> Đăng ngay (Xuất bản)
                                                                </button>
                                                                <button type="button" class="story-dropdown-item btn-cancel-schedule-action" data-story-id="<?php echo $st->ID; ?>" data-story-title="<?php echo esc_attr($st->post_title); ?>">
                                                                    <i class="fa-solid fa-file-pen" style="color: #b45309;"></i> Hủy hẹn (Về bản nháp)
                                                                </button>
                                                            <?php endif; ?>

                                                            <!-- 1. Thêm (chỉ hiện popup ở đây) -->
                                                            <button type="button" class="story-dropdown-item btn-action-quick-add-chapter" data-story-id="<?php echo $st->ID; ?>" data-story-title="<?php echo esc_attr($st->post_title); ?>">
                                                                <i class="fa-solid fa-plus" style="color: #16a34a;"></i> Thêm chương mới
                                                            </button>

                                                            <!-- 2. Sửa mô tả (hiện popup) -->
                                                            <button type="button" class="story-dropdown-item btn-action-edit-story-desc" data-story-id="<?php echo $st->ID; ?>">
                                                                <i class="fa-solid fa-pen-to-square" style="color: var(--primary-green);"></i> Sửa mô tả truyện
                                                            </button>

                                                            <!-- 3. Sửa nội dung (hiện popup) -->
                                                            <button type="button" class="story-dropdown-item btn-action-edit-story-chaps" data-story-id="<?php echo $st->ID; ?>" data-story-title="<?php echo esc_attr($st->post_title); ?>">
                                                                <i class="fa-solid fa-file-pen" style="color: #2563eb;"></i> Sửa nội dung chương
                                                            </button>

                                                            <!-- 4. Xóa chương -->
                                                            <button type="button" class="story-dropdown-item item-danger btn-action-open-delete-chaps" data-story-id="<?php echo $st->ID; ?>" data-story-title="<?php echo esc_attr($st->post_title); ?>">
                                                                <i class="fa-solid fa-rectangle-xmark" style="color: #dc2626;"></i> Xóa chương
                                                            </button>

                                                            <!-- 5. Xóa truyện -->
                                                            <button type="button" class="story-dropdown-item item-danger btn-admin-action" data-action="delete_story" data-story-id="<?php echo $st->ID; ?>" data-story-title="<?php echo esc_attr($st->post_title); ?>">
                                                                <i class="fa-solid fa-trash-can" style="color: #dc2626;"></i> Xóa truyện
                                                            </button>

                                                            <!-- 6. Ẩn truyện / Hiện truyện / Hẹn giờ công khai -->
                                                            <?php if ($st->post_status === 'publish') : ?>
                                                                <button type="button" class="story-dropdown-item btn-admin-action btn-toggle-story-visibility" data-action="hide_story" data-story-id="<?php echo $st->ID; ?>">
                                                                    <i class="fa-solid fa-eye-slash" style="color: #d97706;"></i> Ẩn truyện
                                                                </button>
                                                            <?php elseif ($st->post_status !== 'future') : ?>
                                                                <button type="button" class="story-dropdown-item btn-admin-action btn-toggle-story-visibility" data-action="unhide_story" data-story-id="<?php echo $st->ID; ?>">
                                                                    <i class="fa-solid fa-eye" style="color: var(--primary-green);"></i> Hiện truyện
                                                                </button>
                                                                <button type="button" class="story-dropdown-item btn-action-schedule-draft" data-story-id="<?php echo $st->ID; ?>" data-story-title="<?php echo esc_attr($st->post_title); ?>">
                                                                    <i class="fa-solid fa-clock-rotate-left" style="color: #8b5cf6;"></i> Hẹn giờ công khai
                                                                </button>
                                                            <?php endif; ?>

                                                            <div class="story-dropdown-divider" style="margin: 4px 0; border-top: 1px solid var(--border-color);"></div>

                                                            <!-- 7. Chi tiết (phần chi tiết thì hiện popup có các thông tin như hình 4) -->
                                                            <button type="button" class="story-dropdown-item btn-action-story-full-preview" data-story-id="<?php echo $st->ID; ?>">
                                                                <i class="fa-solid fa-circle-info" style="color: #0284c7;"></i> Chi tiết truyện
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- STATE 2: HIỂN THỊ CHI TIẾT CỤ THỂ CỦA TRUYỆN ĐƯỢC CHỌN (DETAIL HIERARCHICAL VIEW) -->
                    <div id="admStoryDetailView" class="adm-subview-panel" style="display: none;">
                        <!-- Thanh Điều Hướng Quay Lại -->
                        <div class="adm-detail-navigation">
                            <button type="button" class="btn btn-secondary btn-sm" id="btnBackToStoryMaster">
                                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách tất cả truyện
                            </button>
                            <div class="adm-detail-nav-title">
                                <i class="fa-solid fa-circle-info" style="color: var(--primary-green);"></i> Đang xem chi tiết phân cấp CSDL bộ truyện
                            </div>
                        </div>

                        <!-- Card Tổng Quan Chi Tiết Bộ Truyện -->
                        <div class="db-detail-header-card" id="storyDetailHeaderCard">
                            <div class="db-detail-cover-box">
                                <img id="storyDetailCoverImg" src="" alt="Bìa truyện" class="db-detail-cover" />
                            </div>
                            <div class="db-detail-info-box">
                                <div class="db-detail-title-row">
                                    <h2 class="db-detail-title" id="storyDetailTitle">...</h2>
                                    <div class="db-detail-badges" id="storyDetailBadges">
                                        <!-- Badges will be populated dynamically -->
                                    </div>
                                </div>

                                <div class="db-detail-meta-grid">
                                    <div><i class="fa-solid fa-pen-nib"></i> <strong>Tác giả:</strong> <span id="storyDetailAuthor">--</span></div>
                                    <div><i class="fa-solid fa-users"></i> <strong>Nhóm dịch:</strong> <span id="storyDetailTeam">--</span></div>
                                    <div><i class="fa-solid fa-user-pen"></i> <strong>Người đăng:</strong> <span id="storyDetailPostedBy">--</span></div>
                                    <div><i class="fa-solid fa-tags"></i> <strong>Thể loại:</strong> <span id="storyDetailGenres">--</span></div>
                                    <div><i class="fa-solid fa-eye"></i> <strong>Tổng views:</strong> <span id="storyDetailViewsAll">0</span></div>
                                    <div><i class="fa-solid fa-chart-line"></i> <strong>Views tháng:</strong> <span id="storyDetailViewsMonth">0</span></div>
                                    <div><i class="fa-solid fa-hard-drive" style="color:#0284c7;"></i> <strong>Dung lượng:</strong> <span id="storyDetailStorage" style="font-weight:700; color:#0284c7;">--</span></div>
                                </div>

                                <!-- Mô tả truyện thu gọn/mở rộng -->
                                <div class="db-detail-desc-box">
                                    <div class="db-detail-desc-title"><i class="fa-solid fa-align-left"></i> Giới thiệu / Văn án:</div>
                                    <div class="db-detail-desc-text" id="storyDetailDesc">...</div>
                                </div>

                                <!-- Thanh Tác Vụ Của Bộ Truyện -->
                                <div class="db-detail-actions-row">
                                    <button type="button" class="btn btn-primary btn-sm btn-action-edit-story-desc" id="btnDetailEditStoryDesc" data-story-id="">
                                        <i class="fa-solid fa-pen-to-square"></i> Sửa Thông Tin Truyện
                                    </button>
                                    <a href="#" class="btn btn-secondary btn-sm" id="btnDetailAddChapterLink">
                                        <i class="fa-solid fa-plus"></i> Thêm Chương Mới
                                    </a>
                                    <button type="button" class="btn btn-outline btn-sm" id="btnDetailToggleHideStory">
                                        <i class="fa-solid fa-eye-slash"></i> Ẩn Truyện
                                    </button>
                                    <a href="#" target="_blank" class="btn btn-secondary btn-sm" id="btnDetailViewPublicLink">
                                        <i class="fa-solid fa-arrow-up-right-from-square"></i> Xem Trên Website
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- BẢNG PHÂN CẤP CHI TIẾT CÁC CHƯƠNG THUỘC TRUYỆN NÀY (CHILD SUB-TABLE) -->
                        <div class="db-subtable-wrapper">
                            <div class="db-subtable-header">
                                <div class="db-subtable-title">
                                    <i class="fa-solid fa-list-check"></i>
                                    <span>Danh Sách Các Chương Thuộc Bộ Truyện (<strong id="storyDetailChaptersCount">0</strong> chương)</span>
                                </div>
                                <div class="db-subtable-actions">
                                    <input type="text" id="admChapterSearchInput" class="form-input" placeholder="Tìm kiếm chương..." style="height: 32px; font-size: 12.5px; width: 220px;" />
                                    <a href="#" id="btnSubtableAddChapter" class="btn btn-primary btn-xs">
                                        <i class="fa-solid fa-plus"></i> Thêm Chương Mới
                                    </a>
                                </div>
                            </div>

                            <div class="table-responsive db-table-container">
                                <table class="data-table db-data-table" id="tableStoryDetailChapters">
                                    <thead>
                                        <tr>
                                            <th style="width: 70px; text-align: center;">Chương #</th>
                                            <th>Tiêu Đề Chương</th>
                                            <th style="width: 120px;">Số Từ</th>
                                            <th style="width: 130px; text-align: center;">Dung Lượng</th>
                                            <th style="width: 120px;">Trạng Thái</th>
                                            <th style="width: 130px;">Ngày Đăng</th>
                                            <th style="width: 100px;">Lượt Xem</th>
                                            <th style="width: 160px; text-align: center;">Thao Tác</th>
                                        </tr>
                                    </thead>
                                    <tbody id="storyDetailChaptersTbody">
                                        <!-- Chapters loaded dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =================================================================
                     TAB: THỐNG KÊ SỐ LIỆU & PHÂN TÍCH LƯỢT ĐỌC (HÌNH 1 & HÌNH 4)
                     ================================================================= -->
                <section id="admTabAnalytics" class="dash-tab-pane active">
                    <div class="adm-subview-panel">
                        <!-- 1. COMPACT KPI COUNTER STRIP (CHUYỂN TỪ TRÊN XUỐNG ĐÂY THEO HÌNH 4) -->
                        <div class="admin-db-kpi-strip" style="margin-bottom: 24px;">
                            <div class="db-kpi-chip card-open-realtime-modal" style="background: #f0fdf4; border-color: #86efac; cursor: pointer;" onclick="window.muopOpenRealtimeOnlineModal && window.muopOpenRealtimeOnlineModal();" title="Bấm để xem danh sách chi tiết khách online">
                                <span class="db-kpi-icon" style="color: #16a34a;"><i class="fa-solid fa-users-viewfinder"></i></span>
                                <span class="db-kpi-num" id="statAnalyticsLiveOnlineChip" style="color: #16a34a;">0</span>
                                <span class="db-kpi-lbl" style="color: #166534;"><span class="live-pulse-dot" style="display:inline-block; width:6px; height:6px; border-radius:50%; background:#22c55e; margin-right:3px;"></span>Online</span>
                            </div>
                            <div class="db-kpi-chip">
                                <span class="db-kpi-icon"><i class="fa-solid fa-book"></i></span>
                                <span class="db-kpi-num"><?php echo number_format($total_stories); ?></span>
                                <span class="db-kpi-lbl">Truyện</span>
                            </div>
                            <div class="db-kpi-chip">
                                <span class="db-kpi-icon"><i class="fa-solid fa-users"></i></span>
                                <span class="db-kpi-num"><?php echo number_format($total_readers); ?></span>
                                <span class="db-kpi-lbl">Độc Giả</span>
                            </div>
                            <div class="db-kpi-chip">
                                <span class="db-kpi-icon"><i class="fa-solid fa-feather-pointed"></i></span>
                                <span class="db-kpi-num"><?php echo number_format($total_translators); ?></span>
                                <span class="db-kpi-lbl">Dịch Giả</span>
                            </div>
                            <div class="db-kpi-chip">
                                <span class="db-kpi-icon"><i class="fa-solid fa-eye"></i></span>
                                <span class="db-kpi-num"><?php echo number_format($total_month_views); ?></span>
                                <span class="db-kpi-lbl">Views Tháng</span>
                            </div>
                            <div class="db-kpi-chip" style="background: #FFF3E0; border-color: #FFE082;">
                                <span class="db-kpi-icon" style="color: #EE4D2D;"><i class="fa-solid fa-bag-shopping"></i></span>
                                <span class="db-kpi-num" style="color: #D84315;"><?php echo number_format($shopee_clicks); ?></span>
                                <span class="db-kpi-lbl" style="color: #D84315;">Shopee</span>
                            </div>
                            <div class="db-kpi-chip" style="background: #EDE7F6; border-color: #D1C4E9;">
                                <span class="db-kpi-icon" style="color: #4A148C;"><i class="fa-brands fa-tiktok"></i></span>
                                <span class="db-kpi-num" style="color: #4A148C;"><?php echo number_format($tiktok_clicks); ?></span>
                                <span class="db-kpi-lbl" style="color: #4A148C;">TikTok</span>
                            </div>
                        </div>

                        <!-- 2. PHÂN TÍCH TỔNG QUAN TĂNG TRƯỞNG & LƯỢT ĐỌC TOÀN TRANG -->
                        <div class="adm-stat-cards-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">
                            <div id="statAnalyticsLiveOnlineCard" class="card-open-realtime-modal" style="background: linear-gradient(135deg, #f0fdf4, #dcfce7); border: 1.5px solid #86efac; border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm); cursor: pointer; transition: transform 0.15s ease, box-shadow 0.15s ease;" onclick="window.muopOpenRealtimeOnlineModal && window.muopOpenRealtimeOnlineModal();" title="Bấm xem danh sách khách online">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <div style="font-size: 12px; color: #166534; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                                        <span class="live-pulse-dot" style="width: 8px; height: 8px; border-radius: 50%; background: #22c55e; display: inline-block;"></span>
                                        <span>Đang Online Hiện Tại</span>
                                    </div>
                                    <span class="badge" style="background: #16a34a; color: #fff; font-size: 10px; padding: 2px 6px; border-radius: 4px;">Thời gian thực</span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #15803d; margin-top: 6px;" id="statAnalyticsLiveOnline">0</div>
                                <div style="font-size: 12px; color: #166534; margin-top: 4px; display: flex; justify-content: space-between; align-items: center;">
                                    <span>Khách: <strong id="statAnalyticsLiveGuests">0</strong> | TV: <strong id="statAnalyticsLiveMembers">0</strong></span>
                                    <span class="btn-text-open-realtime" style="text-decoration: underline; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; cursor: pointer;" onclick="event.stopPropagation(); window.muopOpenRealtimeOnlineModal && window.muopOpenRealtimeOnlineModal();"><i class="fa-solid fa-arrow-up-right-from-square"></i> Xem</span>
                                </div>
                            </div>
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="font-size: 12px; color: var(--text-muted); font-weight: 700; margin-bottom: 6px;">Tổng Lượt Xem Toàn Trang</div>
                                <div style="font-size: 24px; font-weight: 800; color: #0284c7;"><?php echo number_format($total_views_all); ?></div>
                                <div style="font-size: 12px; color: #16a34a; margin-top: 4px;"><i class="fa-solid fa-chart-line"></i> Tích lũy toàn bộ truyện</div>
                            </div>
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="font-size: 12px; color: var(--text-muted); font-weight: 700; margin-bottom: 6px;">Lượt Xem Tháng Hiện Tại</div>
                                <div style="font-size: 24px; font-weight: 800; color: var(--primary-green);"><?php echo number_format($total_month_views); ?></div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;"><i class="fa-solid fa-calendar"></i> Tháng <?php echo date('m/Y'); ?></div>
                            </div>
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="font-size: 12px; color: var(--text-muted); font-weight: 700; margin-bottom: 6px;">Ước Tính Lương Dịch Giả</div>
                                <div style="font-size: 24px; font-weight: 800; color: #16a34a;"><?php echo number_format($total_month_views * $salary_rate); ?> <span style="font-size: 14px; font-weight: 600;">đ</span></div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Định mức: <?php echo $salary_rate; ?>đ / view</div>
                            </div>
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="font-size: 12px; color: var(--text-muted); font-weight: 700; margin-bottom: 6px;">Bình Quân Lượt Xem / Truyện</div>
                                <div style="font-size: 24px; font-weight: 800; color: #f59e0b;"><?php echo $total_stories > 0 ? number_format(round($total_views_all / $total_stories)) : 0; ?></div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Hiệu suất lưu lượng truyện</div>
                            </div>
                        </div>

                                                <!-- =========================================================================
                             THỐNG KÊ SỐ LƯỢNG ĐỌC THEO NGÀY (HÌNH 2: TOÀN TRANG, TỪNG TRUYỆN, TỪNG CHƯƠNG & LỊCH SỬ)
                             ========================================================================= -->
                        <div class="adm-card read-daily-card" style="background: #ffffff; border: 1.5px solid var(--border-color); border-radius: var(--radius-md); padding: 22px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                            <!-- Header & Filter Bar -->
                            <div class="daily-filter-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid var(--border-light);">
                                <div>
                                    <h3 class="daily-section-title" style="margin: 0; font-size: 16px; font-weight: 700; color: var(--primary-green); display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-solid fa-chart-line"></i> Thống Kê Số Lượng Đọc Theo Ngày
                                    </h3>
                                    <p class="daily-section-desc" style="margin: 4px 0 0; font-size: 12.5px; color: var(--text-muted);">
                                        Theo dõi chi tiết số lượt đọc hôm nay và tra cứu lại lịch sử các ngày trước đó của toàn trang, từng bộ truyện và từng chương.
                                    </p>
                                </div>
                                <div class="daily-filter-controls-wrap" style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
                                    <div class="daily-filter-top-row" style="display: flex; align-items: center; gap: 8px;">
                                        <div class="daily-date-input-wrap" style="display: flex; align-items: center; gap: 6px; background: #f8fafc; border: 1px solid var(--border-color); padding: 4px 10px; border-radius: var(--radius-sm);">
                                            <i class="fa-regular fa-calendar" style="color: var(--primary-green); font-size: 13px;"></i>
                                            <input type="date" id="inputAnalyticsReadDate" class="form-input" value="<?php echo $today_date_str; ?>" style="border: none; background: transparent; padding: 2px 4px; font-size: 13px; font-weight: 600; color: var(--text-color); outline: none;" />
                                        </div>
                                        <button type="button" class="btn btn-primary btn-sm daily-refresh-btn" id="btnRefreshDailyReading" title="Làm mới dữ liệu" style="height: 34px; padding: 0 12px;">
                                            <i class="fa-solid fa-rotate"></i>
                                        </button>
                                    </div>
                                    <div class="btn-group daily-quick-dates-bar" style="display: flex; gap: 4px;">
                                        <button type="button" class="btn btn-outline btn-sm btn-read-quick-date active" data-date="today">Hôm nay</button>
                                        <button type="button" class="btn btn-outline btn-sm btn-read-quick-date" data-date="yesterday">Hôm qua</button>
                                        <button type="button" class="btn btn-outline btn-sm btn-read-quick-date" data-date="day_before">Hôm kia</button>
                                        <button type="button" class="btn btn-outline btn-sm btn-read-quick-date" data-date="7_days">7 ngày qua</button>
                                        <button type="button" class="btn btn-outline btn-sm btn-read-quick-date" data-date="30_days">30 ngày qua</button>
                                    </div>
                                </div>
                            </div>

                            <!-- 4 Thẻ KPI: Toàn Trang Trong Ngày -->
                            <div style="margin-bottom: 20px;">
                                <div class="daily-date-status-row" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                    <div class="daily-date-status-label" style="font-size: 13.5px; font-weight: 700; color: var(--text-color); display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-globe" style="color: #0284c7;"></i> Lượt Đọc Toàn Trang: <span id="labelReadingDateCurrent" style="color: var(--primary-green); font-weight: 800;">Hôm nay (<?php echo date('d/m/Y'); ?>)</span>
                                    </div>
                                    <span id="badgeReadingTotalStories" class="badge daily-date-status-badge" style="background: #e0f2fe; color: #0369a1; font-size: 11.5px; font-weight: 600; padding: 3px 8px; border-radius: 4px;">-- truyện có lượt đọc</span>
                                </div>

                                <div class="adm-stat-cards-grid read-daily-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px;">
                                    <!-- Tổng Lượt Đọc Toàn Trang Trong Ngày -->
                                    <div class="read-daily-kpi-card" style="background: linear-gradient(135deg, #eff6ff, #dbeafe); border: 1.5px solid #93c5fd; border-radius: var(--radius-md); padding: 16px; box-shadow: var(--shadow-sm);">
                                        <div class="daily-kpi-title" style="font-size: 12px; color: #1e40af; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                                            <i class="fa-solid fa-book-open-reader"></i> Tổng Lượt Đọc Toàn Trang
                                        </div>
                                        <div class="daily-kpi-number" style="font-size: 26px; font-weight: 800; color: #1d4ed8; margin-top: 6px;" id="statDailySiteTotalReads"><?php echo number_format($today_site_total_reads); ?></div>
                                        <div class="daily-kpi-sub" style="font-size: 11.5px; color: #3b82f6; margin-top: 4px;">Tất cả lượt đọc trong ngày</div>
                                    </div>

                                    <!-- Lượt Đọc Chương Thực Tế -->
                                    <div class="read-daily-kpi-card" style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: var(--radius-md); padding: 16px; box-shadow: var(--shadow-sm);">
                                        <div class="daily-kpi-title" style="font-size: 12px; color: #166534; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                                            <i class="fa-solid fa-file-lines"></i> Lượt Đọc Chương Thực Tế
                                        </div>
                                        <div class="daily-kpi-number" style="font-size: 24px; font-weight: 800; color: #15803d; margin-top: 6px;" id="statDailySiteChapterReads"><?php echo number_format($today_site_chapter_reads); ?></div>
                                        <div class="daily-kpi-sub" style="font-size: 11.5px; color: #16a34a; margin-top: 4px;">Độc giả đọc nội dung chương</div>
                                    </div>

                                    <!-- Lượt Xem Giới Thiệu Truyện -->
                                    <div class="read-daily-kpi-card" style="background: #fffbeb; border: 1.5px solid #fde68a; border-radius: var(--radius-md); padding: 16px; box-shadow: var(--shadow-sm);">
                                        <div class="daily-kpi-title" style="font-size: 12px; color: #92400e; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                                            <i class="fa-solid fa-eye"></i> Xem Trang Giới Thiệu
                                        </div>
                                        <div class="daily-kpi-number" style="font-size: 24px; font-weight: 800; color: #b45309; margin-top: 6px;" id="statDailySiteIntroViews"><?php echo number_format($today_site_intro_views); ?></div>
                                        <div class="daily-kpi-sub" style="font-size: 11.5px; color: #d97706; margin-top: 4px;">Khám phá bìa & mô tả truyện</div>
                                    </div>

                                    <!-- Độc Giả Độc Lập -->
                                    <div class="read-daily-kpi-card" style="background: #faf5ff; border: 1.5px solid #d8b4fe; border-radius: var(--radius-md); padding: 16px; box-shadow: var(--shadow-sm);">
                                        <div class="daily-kpi-title" style="font-size: 12px; color: #6b21a8; font-weight: 700; display: flex; align-items: center; gap: 6px;">
                                            <i class="fa-solid fa-users"></i> Độc Giả Độc Lập
                                        </div>
                                        <div class="daily-kpi-number" style="font-size: 24px; font-weight: 800; color: #7e22ce; margin-top: 6px;" id="statDailySiteUniqueReaders"><?php echo number_format($today_site_unique); ?></div>
                                        <div class="daily-kpi-sub" style="font-size: 11.5px; color: #a855f7; margin-top: 4px;">Theo IP / Tài khoản duy nhất</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Thanh điều hướng phụ: 1. Từng Truyện | 2. Từng Chương | 3. Lịch Sử Các Ngày Trước Đó -->
                            <div class="read-daily-subtabs-toolbar" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; border-bottom: 2px solid var(--border-color); padding-bottom: 8px;">
                                <div class="read-daily-subtabs-group" style="display: flex; gap: 8px;">
                                    <button type="button" class="btn btn-sm btn-subtab-reading active" data-subtab="by-story" style="font-weight: 700; padding: 6px 14px; border-radius: var(--radius-sm); border: 1px solid #86efac; background: #f0fdf4; color: #166534;">
                                        <i class="fa-solid fa-book"></i> Thống Kê Từng Truyện (<span id="countSubTabStories">0</span>)
                                    </button>
                                    <button type="button" class="btn btn-sm btn-subtab-reading" data-subtab="by-chapter" style="font-weight: 700; padding: 6px 14px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: #ffffff; color: var(--text-color);">
                                        <i class="fa-solid fa-list-ol"></i> Thống Kê Từng Chương (<span id="countSubTabChapters">0</span>)
                                    </button>
                                    <button type="button" class="btn btn-sm btn-subtab-reading" data-subtab="by-history" style="font-weight: 700; padding: 6px 14px; border-radius: var(--radius-sm); border: 1px solid var(--border-color); background: #ffffff; color: var(--text-color);">
                                        <i class="fa-solid fa-calendar-days"></i> Lịch Sử Các Ngày Trước Đó
                                    </button>
                                </div>

                                <!-- Bộ lọc theo truyện & Ô Tìm Kiếm -->
                                <div class="read-daily-filter-search-wrap" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <!-- Hidden native select for full backward compatibility with any form/AJAX handlers -->
                                    <select id="selectReadingStoryFilter" style="display: none;">
                                        <option value="0">Tất cả truyện</option>
                                        <?php foreach ($all_published_stories as $st_opt) : ?>
                                            <option value="<?php echo $st_opt->ID; ?>"><?php echo esc_html($st_opt->post_title); ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                    <!-- CUSTOM STORY SELECTOR COMPONENT (ĐẸP, CÓ HÌNH BÌA, TÌM KIẾM NHANH) -->
                                    <div class="custom-story-select-container" id="customReadingStorySelect">
                                        <!-- Trigger button -->
                                        <button type="button" class="custom-story-select-trigger" id="btnStorySelectTrigger" title="Lọc xem thống kê theo bộ truyện">
                                            <span class="story-trigger-icon" id="storyTriggerIcon"><i class="fa-solid fa-book-bookmark"></i></span>
                                            <span class="story-trigger-text" id="storySelectTriggerText">Tất cả truyện (<?php echo count($all_published_stories); ?>)</span>
                                            <span class="story-trigger-clear" id="btnStorySelectClear" title="Bỏ lọc, xem tất cả" style="display: none;">
                                                <i class="fa-solid fa-xmark"></i>
                                            </span>
                                            <span class="story-trigger-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                                        </button>

                                        <!-- Dropdown Menu -->
                                        <div class="custom-story-select-dropdown" id="storySelectDropdown">
                                            <!-- Search Inside Dropdown -->
                                            <div class="story-dropdown-search-wrap">
                                                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                                                <input type="text" id="inputFilterStoryOptions" class="story-dropdown-search-input" placeholder="Gõ tên truyện hoặc dịch giả..." autocomplete="off" />
                                                <button type="button" class="story-dropdown-search-clear" id="btnClearStorySearch" style="display: none;" title="Xóa ô tìm kiếm">
                                                    <i class="fa-solid fa-circle-xmark"></i>
                                                </button>
                                            </div>

                                            <!-- Options List -->
                                            <div class="story-dropdown-list" id="storyDropdownList">
                                                <!-- Option 0: Tất cả truyện -->
                                                <div class="story-dropdown-item active" data-story-id="0" data-story-title="Tất cả truyện (<?php echo count($all_published_stories); ?>)" data-search-text="tất cả truyện all toan bo">
                                                    <div class="story-item-icon-box all-stories">
                                                        <i class="fa-solid fa-layer-group"></i>
                                                    </div>
                                                    <div class="story-item-content">
                                                        <div class="story-item-title">Tất cả truyện</div>
                                                        <div class="story-item-sub">Thống kê toàn bộ <?php echo count($all_published_stories); ?> bộ truyện trên website</div>
                                                    </div>
                                                    <div class="story-item-check"><i class="fa-solid fa-check"></i></div>
                                                </div>

                                                <!-- Story Options -->
                                                <?php foreach ($all_published_stories as $st_opt) : 
                                                    $st_thumb = get_the_post_thumbnail_url($st_opt->ID, 'thumbnail');
                                                    $st_author = get_the_author_meta('display_name', $st_opt->post_author) ?: 'Hệ thống';
                                                    $st_clean_title = esc_html($st_opt->post_title);
                                                    $search_keywords = mb_strtolower($st_opt->post_title . ' ' . $st_author . ' ' . $st_opt->ID, 'UTF-8');
                                                ?>
                                                    <div class="story-dropdown-item" 
                                                         data-story-id="<?php echo $st_opt->ID; ?>" 
                                                         data-story-title="<?php echo esc_attr($st_opt->post_title); ?>"
                                                         data-story-thumb="<?php echo esc_url($st_thumb); ?>"
                                                         data-search-text="<?php echo esc_attr($search_keywords); ?>">
                                                        <div class="story-item-icon-box">
                                                            <?php if ($st_thumb) : ?>
                                                                <img src="<?php echo esc_url($st_thumb); ?>" alt="" class="story-item-thumb" />
                                                            <?php else : ?>
                                                                <i class="fa-solid fa-book-open"></i>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="story-item-content">
                                                            <div class="story-item-title"><?php echo $st_clean_title; ?></div>
                                                            <div class="story-item-sub">
                                                                <span><i class="fa-solid fa-feather-pointed"></i> <?php echo esc_html($st_author); ?></span>
                                                                <span class="story-id-tag">#<?php echo $st_opt->ID; ?></span>
                                                            </div>
                                                        </div>
                                                        <div class="story-item-check"><i class="fa-solid fa-check"></i></div>
                                                    </div>
                                                <?php endforeach; ?>

                                                <!-- Empty State for Search -->
                                                <div class="story-dropdown-empty" id="storyDropdownEmpty" style="display: none;">
                                                    <i class="fa-solid fa-book-skull"></i>
                                                    <span>Không tìm thấy bộ truyện nào phù hợp</span>
                                                </div>
                                            </div>

                                            <!-- Dropdown Footer -->
                                            <div class="story-dropdown-footer">
                                                <span>Tổng cộng: <strong><?php echo count($all_published_stories); ?></strong> bộ truyện</span>
                                                <span class="footer-hint"><i class="fa-solid fa-arrow-pointer"></i> Nhấp để chọn</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Ô Tìm Kiếm theo từ khóa trong bảng -->
                                    <div class="reading-table-search-box" style="position: relative; width: 200px;">
                                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 12px; color: var(--text-muted);"></i>
                                        <input type="text" id="inputDailyReadingSearch" class="form-input" placeholder="Tìm truyện, chương..." style="height: 36px; padding-left: 28px; font-size: 12.5px; border-radius: 8px;" />
                                    </div>
                                </div>
                            </div>

                            <!-- 1. BẢNG THỐNG KÊ TỪNG TRUYỆN TRONG NGÀY -->
                            <div id="panelReadingByStory" class="reading-subtab-panel">
                                <div class="table-responsive db-table-container">
                                    <table class="data-table db-data-table" style="font-size: 13px;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px; text-align: center;">STT</th>
                                                <th style="min-width: 260px;">Tên Bộ Truyện</th>
                                                <th style="width: 140px;">Dịch Giả</th>
                                                <th style="width: 120px; text-align: center; color: #1d4ed8;">Tổng Lượt Đọc</th>
                                                <th style="width: 110px; text-align: center; color: #15803d;">Đọc Chương</th>
                                                <th style="width: 110px; text-align: center; color: #b45309;">Xem Giới Thiệu</th>
                                                <th style="width: 110px; text-align: center; color: #7e22ce;">Độc Giả</th>
                                                <th style="width: 120px; text-align: center;">Tỷ Lệ % Toàn Trang</th>
                                                <th style="width: 130px; text-align: center;">Thao Tác</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dailyReadingStoriesBody">
                                            <!-- Rendered by AJAX -->
                                        </tbody>
                                    </table>
                                </div>
                                <div id="dailyReadingStoriesEmpty" style="display: none; text-align: center; padding: 35px 20px; color: var(--text-muted);">
                                    <i class="fa-solid fa-book-open" style="font-size: 28px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                                    Không có lượt đọc truyện nào trong ngày được chọn.
                                </div>
                            </div>

                            <!-- 2. BẢNG THỐNG KÊ TỪNG CHƯƠNG TRONG NGÀY -->
                            <div id="panelReadingByChapter" class="reading-subtab-panel" style="display: none;">
                                <div class="table-responsive db-table-container">
                                    <table class="data-table db-data-table" style="font-size: 13px;">
                                        <thead>
                                            <tr>
                                                <th style="width: 50px; text-align: center;">STT</th>
                                                <th style="min-width: 220px;">Bộ Truyện</th>
                                                <th style="min-width: 200px;">Chương Đọc</th>
                                                <th style="width: 130px; text-align: center; color: #15803d;">Lượt Đọc Trong Ngày</th>
                                                <th style="width: 120px; text-align: center; color: #7e22ce;">Độc Giả Độc Lập</th>
                                                <th style="width: 110px; text-align: center;">Tỷ Lệ %</th>
                                                <th style="width: 130px; text-align: center;">Lần Đọc Gần Nhất</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dailyReadingChaptersBody">
                                            <!-- Rendered by AJAX -->
                                        </tbody>
                                    </table>
                                </div>
                                <div id="dailyReadingChaptersEmpty" style="display: none; text-align: center; padding: 35px 20px; color: var(--text-muted);">
                                    <i class="fa-solid fa-file-lines" style="font-size: 28px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                                    Không có lượt đọc chương nào trong ngày được chọn.
                                </div>
                            </div>

                            <!-- 3. BẢNG LỊCH SỬ CÁC NGÀY TRƯỚC ĐÓ -->
                            <div id="panelReadingByHistory" class="reading-subtab-panel" style="display: none;">
                                <div class="table-responsive db-table-container">
                                    <table class="data-table db-data-table" style="font-size: 13px;">
                                        <thead>
                                            <tr>
                                                <th style="min-width: 130px;">Ngày</th>
                                                <th style="width: 110px;">Thứ</th>
                                                <th style="width: 130px; text-align: center; color: #1d4ed8; font-weight: 700;">Tổng Lượt Đọc Toàn Trang</th>
                                                <th style="width: 120px; text-align: center; color: #15803d;">Đọc Chương</th>
                                                <th style="width: 120px; text-align: center; color: #b45309;">Xem Giới Thiệu</th>
                                                <th style="width: 120px; text-align: center; color: #7e22ce;">Độc Giả Độc Lập</th>
                                                <th style="width: 110px; text-align: center;">Số Truyện Đọc</th>
                                                <th style="width: 120px; text-align: center;">Lần Đọc Cuối</th>
                                                <th style="width: 120px; text-align: center;">Hành Động</th>
                                            </tr>
                                        </thead>
                                        <tbody id="dailyReadingHistoryBody">
                                            <!-- Rendered by AJAX -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- 3. TOP 10 TRUYỆN ĐƯỢC ĐỌC NHIỀU NHẤT TRÊN WEB -->
                        <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                                <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-color); display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-trophy" style="color: #eab308;"></i> Top 10 Truyện Được Đọc Nhiều Nhất Toàn Web
                                </h3>
                                <span style="font-size: 12px; color: var(--text-muted);">Sắp xếp theo tổng lượt đọc thực tế</span>
                            </div>
                            <div class="table-responsive db-table-container">
                                <table class="data-table db-data-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 60px; text-align: center;">Hạng</th>
                                            <th>Tên Truyện</th>
                                            <th>Team Dịch</th>
                                            <th>Người Đăng</th>
                                            <th style="width: 100px; text-align: center;">Số Chương</th>
                                            <th style="width: 140px; text-align: center;">Tổng Lượt Xem</th>
                                            <th style="width: 120px; text-align: center;">Tỷ Lệ Traffic</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $rank = 1;
                                        foreach ($top_10_stories as $st_top) :
                                            $top_views = (int) get_post_meta($st_top->ID, '_truyen_views', true);
                                            $top_chaps = count(muop_get_story_chapters($st_top->ID));
                                            $top_author = get_the_author_meta('display_name', $st_top->post_author);
                                            $top_team = get_post_meta($st_top->ID, '_truyen_team', true);
                                            if (empty($top_team)) {
                                                $top_terms = wp_get_post_terms($st_top->ID, 'team_dich');
                                                $top_team = !empty($top_terms) ? $top_terms[0]->name : 'Tiệm Trà Hoa Đào';
                                            }
                                            $traffic_pct = $total_views_all > 0 ? round(($top_views / $total_views_all) * 100, 1) : 0;
                                        ?>
                                            <tr>
                                                <td style="text-align: center;">
                                                    <?php if ($rank === 1) : ?>
                                                        <span style="background: #fef08a; color: #854d0e; padding: 3px 8px; border-radius: 6px; font-weight: 800; font-size: 12px;"><i class="fa-solid fa-crown"></i> 1</span>
                                                    <?php elseif ($rank === 2) : ?>
                                                        <span style="background: #e2e8f0; color: #334155; padding: 3px 8px; border-radius: 6px; font-weight: 800; font-size: 12px;">2</span>
                                                    <?php elseif ($rank === 3) : ?>
                                                        <span style="background: #fed7aa; color: #9a3412; padding: 3px 8px; border-radius: 6px; font-weight: 800; font-size: 12px;">3</span>
                                                    <?php else : ?>
                                                        <span style="font-weight: 700; color: #64748b;"><?php echo $rank; ?></span>
                                                    <?php endif; $rank++; ?>
                                                </td>
                                                <td>
                                                    <strong><a href="javascript:void(0)" class="btn-open-story-details" data-story-id="<?php echo $st_top->ID; ?>" style="color: var(--primary-green); text-decoration: none;"><?php echo esc_html($st_top->post_title); ?></a></strong>
                                                </td>
                                                <td><?php echo esc_html($top_team); ?></td>
                                                <td><?php echo esc_html($top_author); ?></td>
                                                <td style="text-align: center;"><strong><?php echo $top_chaps; ?></strong> chương</td>
                                                <td style="text-align: center; font-weight: 700; color: #0284c7;"><i class="fa-solid fa-eye"></i> <?php echo number_format($top_views); ?></td>
                                                <td style="text-align: center;">
                                                    <div style="font-size: 12px; font-weight: 700;"><?php echo $traffic_pct; ?>%</div>
                                                    <div style="width: 100%; height: 5px; background: #e2e8f0; border-radius: 3px; overflow: hidden; margin-top: 3px;">
                                                        <div style="width: <?php echo min(100, $traffic_pct * 3); ?>%; height: 100%; background: var(--primary-green);"></div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 4. PHÂN TÍCH LƯỢT ĐỌC THEO TỪNG DỊCH GIẢ & TEAM DỊCH -->
                        <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-sm);">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px;">
                                <h3 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-color); display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-chart-pie" style="color: #6366f1;"></i> Phân Tích Lượt Đọc Theo Từng Dịch Giả & Người Đăng
                                </h3>
                                <span style="font-size: 12px; color: var(--text-muted);">Đánh giá hiệu suất và thù lao thực nhận</span>
                            </div>
                            <div class="table-responsive db-table-container">
                                <table class="data-table db-data-table">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px; text-align: center;">STT</th>
                                            <th>Dịch Giả / Người Đăng</th>
                                            <th style="width: 110px; text-align: center;">Số Truyện</th>
                                            <th style="width: 110px; text-align: center;">Số Chương</th>
                                            <th style="width: 130px; text-align: center;">Tổng Lượt Đọc</th>
                                            <th style="width: 130px; text-align: center;">Views Tháng</th>
                                            <th style="width: 150px; text-align: center;">Thù Lao Tháng (VNĐ)</th>
                                            <th style="width: 120px; text-align: center;">Tỷ Lệ Đóng Góp</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $tr_stt = 1;
                                        foreach ($translator_stats as $ts) : 
                                            $contrib_pct = $total_views_all > 0 ? round(($ts['total_views'] / $total_views_all) * 100, 1) : 0;
                                            $salary_est = $ts['month_views'] * $salary_rate;
                                        ?>
                                            <tr>
                                                <td style="text-align: center; font-weight: 600; color: #64748b;"><?php echo $tr_stt++; ?></td>
                                                <td>
                                                    <div style="display: flex; align-items: center; gap: 8px;">
                                                        <div style="width: 28px; height: 28px; border-radius: 50%; background: var(--pastel-green); color: var(--primary-green); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px;">
                                                            <?php echo esc_html(strtoupper(substr($ts['name'], 0, 1))); ?>
                                                        </div>
                                                        <strong><?php echo esc_html($ts['name']); ?></strong>
                                                    </div>
                                                </td>
                                                <td style="text-align: center;"><strong><?php echo $ts['stories_count']; ?></strong> bộ</td>
                                                <td style="text-align: center;"><strong><?php echo $ts['chapters_count']; ?></strong> chương</td>
                                                <td style="text-align: center; font-weight: 700; color: #0284c7;"><i class="fa-solid fa-eye"></i> <?php echo number_format($ts['total_views']); ?></td>
                                                <td style="text-align: center; font-weight: 700; color: var(--primary-green);"><?php echo number_format($ts['month_views']); ?></td>
                                                <td style="text-align: center; font-weight: 700; color: #16a34a;"><?php echo number_format($salary_est); ?> đ</td>
                                                <td style="text-align: center;">
                                                    <div style="font-size: 12px; font-weight: 700;"><?php echo $contrib_pct; ?>%</div>
                                                    <div style="width: 100%; height: 5px; background: #e2e8f0; border-radius: 3px; overflow: hidden; margin-top: 3px;">
                                                        <div style="width: <?php echo min(100, $contrib_pct * 2); ?>%; height: 100%; background: #6366f1;"></div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =================================================================
                     TAB: QUẢN LÝ KHÁCH ĐỌC TRUYỆN THEO NGÀY (MỚI)
                     ================================================================= -->
                <section id="admTabVisitorLogs" class="dash-tab-pane">
                    <div class="adm-subview-panel">
                        <!-- 1. Header & Giới thiệu tính năng -->
                        <div class="db-splitter-container" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px 24px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 44px; height: 44px; border-radius: 10px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                        <i class="fa-solid fa-users-viewfinder"></i>
                                    </div>
                                    <div>
                                        <h3 style="margin: 0; font-size: 16.5px; font-weight: 700; color: var(--text-color);">Quản Lý Khách Đọc Truyện</h3>
                                        <p style="margin: 3px 0 0; font-size: 13px; color: var(--text-muted);">
                                            Theo dõi chi tiết số người vào đọc truyện trong từng ngày, địa chỉ IP, đọc truyện gì, chương mấy và thời gian cụ thể.
                                        </p>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                    <button type="button" class="btn btn-secondary btn-sm" id="btnRefreshVisitorLogs">
                                        <i class="fa-solid fa-arrow-rotate-right"></i> Làm mới
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Thẻ thống kê tổng quan trong ngày đã chọn -->
                        <div class="adm-stat-cards-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Số Người Đọc (IP)</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-users"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #0284c7; margin-top: 6px;" id="statVisitorUniqueReaders">0</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;" id="statVisitorDateLabel">Ngày đang xem: --/--/----</div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Tổng Lượt Đọc Chương</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #f0fdf4; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-book-open-reader"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #16a34a; margin-top: 6px;" id="statVisitorTotalReads">0</div>
                                <div style="font-size: 12px; color: #16a34a; margin-top: 4px;"><i class="fa-solid fa-circle-check"></i> Toàn bộ lượt đọc chương</div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Khách Vãng Lai</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #fff7ed; color: #ea580c; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-user-secret"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #ea580c; margin-top: 6px;" id="statVisitorGuests">0</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Độc giả chưa đăng nhập</div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Thành Viên Đăng Nhập</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #faf5ff; color: #7c3aed; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-id-badge"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #7c3aed; margin-top: 6px;" id="statVisitorMembers">0</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Tài khoản độc giả & dịch giả</div>
                            </div>

                            <div class="card-open-realtime-modal" style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm); cursor: pointer; transition: transform 0.15s ease, box-shadow 0.15s ease;" onclick="window.muopOpenRealtimeOnlineModal && window.muopOpenRealtimeOnlineModal();" title="Bấm xem chi tiết danh sách">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: #166534; font-weight: 700;">Đang Online (Trực Tiếp)</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-signal"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #15803d; margin-top: 6px;" id="statVisitorLiveOnline">0</div>
                                <div style="font-size: 12px; color: #166534; margin-top: 4px; display: flex; justify-content: space-between; align-items: center;">
                                    <span>Khách: <strong id="statVisitorLiveGuests">0</strong> | TV: <strong id="statVisitorLiveMembers">0</strong></span>
                                    <span class="btn-text-open-realtime" style="text-decoration: underline; font-weight: 700; cursor: pointer;" onclick="event.stopPropagation(); window.muopOpenRealtimeOnlineModal && window.muopOpenRealtimeOnlineModal();"><i class="fa-solid fa-eye"></i> Xem</span>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Thanh điều hướng ngày & bộ lọc dữ liệu -->
                        <div class="admin-table-toolbar" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 20px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
                            <div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; width: 100%;">
                                <!-- Bộ chọn ngày -->
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <label for="inputVisitorDate" style="font-size: 13px; font-weight: 700; color: var(--text-color); margin-bottom: 0;">
                                        <i class="fa-regular fa-calendar-days" style="color: #0284c7;"></i> Chọn ngày:
                                    </label>
                                    <input type="date" id="inputVisitorDate" class="form-input" style="height: 36px; padding: 4px 10px; font-size: 13px; font-weight: 600; width: 150px;" value="<?php echo current_time('Y-m-d'); ?>" max="<?php echo current_time('Y-m-d'); ?>" />
                                    
                                    <!-- Nút chọn nhanh -->
                                    <div style="display: inline-flex; gap: 6px;" id="quickVisitorDateButtons">
                                        <button type="button" class="btn btn-outline btn-xs btn-quick-visitor-date" data-date="all">Tất cả</button>
                                        <button type="button" class="btn btn-outline btn-xs btn-quick-visitor-date active" data-date="<?php echo current_time('Y-m-d'); ?>">Hôm nay</button>
                                        <button type="button" class="btn btn-outline btn-xs btn-quick-visitor-date" data-date="<?php echo date('Y-m-d', strtotime('-1 day', strtotime(current_time('Y-m-d')))); ?>">Hôm qua</button>
                                        <button type="button" class="btn btn-outline btn-xs btn-quick-visitor-date" data-date="<?php echo date('Y-m-d', strtotime('-2 days', strtotime(current_time('Y-m-d')))); ?>">Hôm kia</button>
                                    </div>
                                </div>

                                <!-- Tìm kiếm & lọc đối tượng -->
                                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; flex: 1; justify-content: flex-end; min-width: 260px;">
                                    <div style="position: relative; min-width: 200px; flex: 1; max-width: 280px;">
                                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 12px; color: var(--text-muted); pointer-events: none;"></i>
                                        <input type="text" id="inputVisitorSearch" class="form-input" placeholder="Tìm IP, tên truyện, chương..." style="height: 36px; padding-left: 30px; font-size: 13px;" />
                                    </div>

                                    <select id="selectVisitorUserType" class="form-input" style="height: 36px; padding: 4px 10px; font-size: 13px; width: 140px;">
                                        <option value="all">Tất cả đối tượng</option>
                                        <option value="guest">Khách vãng lai</option>
                                        <option value="member">Thành viên</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Bảng danh sách chi tiết khách đọc -->
                        <div class="table-responsive db-table-container" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); overflow-x: auto;">
                            <table class="data-table db-data-table" style="width: 100%; min-width: 860px; font-size: 13px;" id="tableVisitorLogs">
                                <thead>
                                    <tr>
                                        <th style="width: 50px; text-align: center;">STT</th>
                                        <th style="width: 125px; text-align: center;">Thời Gian</th>
                                        <th style="width: 150px;">Địa Chỉ IP</th>
                                        <th style="width: 110px; text-align: center;">Thiết Bị</th>
                                        <th style="width: 150px;">Người Đọc</th>
                                        <th style="min-width: 200px;">Bộ Truyện Đọc</th>
                                        <th style="width: 130px; text-align: center;">Chương Mấy</th>
                                        <th style="width: 100px; text-align: center;">Thao Tác</th>
                                    </tr>
                                </thead>
                                <tbody id="visitorLogsListBody">
                                    <tr>
                                        <td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);">
                                            <i class="fa-solid fa-spinner fa-spin" style="font-size: 20px; margin-bottom: 8px; display: block; color: var(--primary-green);"></i>
                                            Đang tải danh sách khách đọc truyện...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div id="visitorLogsEmpty" style="display: none; padding: 40px 20px; text-align: center; color: var(--text-muted); font-size: 13.5px;">
                                <i class="fa-solid fa-inbox" style="font-size: 32px; margin-bottom: 10px; display: block; opacity: 0.4;"></i>
                                Không có lượt đọc nào trong ngày đã chọn hoặc không khớp với bộ lọc tìm kiếm.
                            </div>
                        </div>

                        <!-- 5. Phân trang -->
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 16px; flex-wrap: wrap; gap: 10px;" id="visitorLogsPaginationWrap">
                            <div style="font-size: 13px; color: var(--text-muted);" id="visitorLogsPaginationInfo">
                                Hiển thị 0 / 0 lượt đọc
                            </div>
                            <div style="display: flex; gap: 6px;" id="visitorLogsPaginationBtns">
                                <!-- Dynamic pagination buttons -->
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =================================================================
                     TAB: QUẢN LÝ AUDIO TRUYỆN (HÌNH 4 MỚI)
                     ================================================================= -->
                <section id="admTabAudio" class="dash-tab-pane">
                    <div class="adm-subview-panel">
                        <!-- 1. Header & Giới thiệu tính năng -->
                        <div class="db-splitter-container" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px 24px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 44px; height: 44px; border-radius: 10px; background: #ecfeff; color: #0891b2; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                        <i class="fa-solid fa-headphones"></i>
                                    </div>
                                    <div>
                                        <h3 style="margin: 0; font-size: 16.5px; font-weight: 700; color: var(--text-color);">Quản Lý Lượt Nghe Audio</h3>
                                        <p style="margin: 3px 0 0; font-size: 13px; color: var(--text-muted);">
                                            Theo dõi chi tiết số lượt đã nghe audio, số người nghe, truyện nào, chương nào, thiết bị và thời gian nghe cụ thể.
                                        </p>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                    <button type="button" class="btn btn-outline btn-sm" id="btnCompressAllAudio" style="color: #16a34a; border-color: #86efac; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;" title="Quét và nén tất cả các file audio trên hosting xuống dung lượng thấp nhất">
                                        <i class="fa-solid fa-file-zipper"></i> Nén Toàn Bộ Audio Đã Tải Lên
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" id="btnRefreshAudioLogs">
                                        <i class="fa-solid fa-arrow-rotate-right"></i> Làm mới
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Thẻ thống kê tổng quan -->
                        <div class="adm-stat-cards-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Tổng Lượt Nghe</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #ecfeff; color: #0891b2; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-play"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #0891b2; margin-top: 6px;" id="statAudioTotalListens">0</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;" id="statAudioDateLabel">Toàn bộ lượt nghe audio</div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Lượt Nghe Hôm Nay</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #f0fdf4; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-calendar-day"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #16a34a; margin-top: 6px;" id="statAudioTodayListens">0</div>
                                <div style="font-size: 12px; color: #16a34a; margin-top: 4px;"><i class="fa-solid fa-bolt"></i> Cập nhật theo thời gian thực</div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Số Người Nghe (IP)</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #faf5ff; color: #9333ea; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-users"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #9333ea; margin-top: 6px;" id="statAudioUniqueListeners">0</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Người nghe độc lập</div>
                            </div>

                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Truyện & Chương Audio</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #fff7ed; color: #ea580c; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-music"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #ea580c; margin-top: 6px;" id="statAudioStoriesChapters">0 / 0</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Bộ truyện / Chương có audio</div>
                            </div>
                        </div>

                        <!-- 3. Thanh điều hướng ngày & bộ lọc dữ liệu -->
                        <div class="admin-table-toolbar" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 20px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
                            <div style="display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; width: 100%;">
                                <!-- Bộ chọn ngày -->
                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                    <label for="inputAudioDate" style="font-size: 13px; font-weight: 700; color: var(--text-color); margin-bottom: 0;">
                                        <i class="fa-regular fa-calendar-days" style="color: #0891b2;"></i> Chọn ngày:
                                    </label>
                                    <input type="date" id="inputAudioDate" class="form-input" style="height: 36px; padding: 4px 10px; font-size: 13px; font-weight: 600; width: 150px;" value="" max="<?php echo current_time('Y-m-d'); ?>" />
                                    
                                    <!-- Nút chọn nhanh -->
                                    <div style="display: inline-flex; gap: 6px;" id="quickAudioDateButtons">
                                        <button type="button" class="btn btn-outline btn-xs btn-quick-audio-date active" data-date="all">Tất cả các ngày</button>
                                        <button type="button" class="btn btn-outline btn-xs btn-quick-audio-date" data-date="<?php echo current_time('Y-m-d'); ?>">Hôm nay</button>
                                        <button type="button" class="btn btn-outline btn-xs btn-quick-audio-date" data-date="<?php echo date('Y-m-d', strtotime('-1 day', strtotime(current_time('Y-m-d')))); ?>">Hôm qua</button>
                                        <button type="button" class="btn btn-outline btn-xs btn-quick-audio-date" data-date="<?php echo date('Y-m-d', strtotime('-2 days', strtotime(current_time('Y-m-d')))); ?>">Hôm kia</button>
                                    </div>
                                </div>

                                <!-- Tìm kiếm & Chọn chế độ xem -->
                                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; flex: 1; justify-content: flex-end; min-width: 260px;">
                                    <div style="position: relative; min-width: 200px; flex: 1; max-width: 280px;">
                                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 12px; color: var(--text-muted); pointer-events: none;"></i>
                                        <input type="text" id="inputAudioSearch" class="form-input" placeholder="Tìm IP, tên truyện, chương..." style="height: 36px; padding-left: 30px; font-size: 13px;" />
                                    </div>

                                    <div style="display: inline-flex; border: 1px solid var(--border-color); border-radius: var(--radius-sm); overflow: hidden;">
                                        <button type="button" class="btn btn-xs btn-audio-view active" data-view="logs" style="padding: 6px 12px; font-weight: 600;">
                                            <i class="fa-solid fa-list-ul"></i> Chi tiết lượt nghe
                                        </button>
                                        <button type="button" class="btn btn-xs btn-audio-view" data-view="stories" style="padding: 6px 12px; font-weight: 600; background: #fff; color: var(--text-muted);">
                                            <i class="fa-solid fa-book"></i> Theo bộ truyện
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4.1. Bảng 1: Danh sách chi tiết lượt nghe audio -->
                        <div id="audioViewLogs" class="table-responsive db-table-container" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); overflow-x: auto;">
                            <table class="data-table db-data-table" style="width: 100%; min-width: 880px; font-size: 13px;" id="tableAudioLogs">
                                <thead>
                                    <tr>
                                        <th style="width: 50px; text-align: center;">STT</th>
                                        <th style="width: 135px; text-align: center;">Thời Gian Nghe</th>
                                        <th style="width: 150px;">Người Nghe (IP)</th>
                                        <th style="width: 110px; text-align: center;">Thiết Bị</th>
                                        <th style="min-width: 220px;">Bộ Truyện</th>
                                        <th style="width: 130px; text-align: center;">Chương Nghe</th>
                                        <th style="width: 140px; text-align: center;">Nghe Thử / Link</th>
                                    </tr>
                                </thead>
                                <tbody id="audioLogsListBody">
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">
                                            <i class="fa-solid fa-spinner fa-spin" style="font-size: 20px; margin-bottom: 8px; display: block; color: #0891b2;"></i>
                                            Đang tải dữ liệu lượt nghe audio...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div id="audioLogsEmpty" style="display: none; padding: 40px 20px; text-align: center; color: var(--text-muted); font-size: 13.5px;">
                                <i class="fa-solid fa-headphones-simple" style="font-size: 32px; margin-bottom: 10px; display: block; opacity: 0.4;"></i>
                                Chưa có lượt nghe audio nào phù hợp với bộ lọc hoặc khoảng thời gian đã chọn.
                            </div>
                        </div>

                        <!-- 4.2. Bảng 2: Thống kê tổng hợp theo bộ truyện -->
                        <div id="audioViewStories" style="display: none;" class="table-responsive db-table-container" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); box-shadow: var(--shadow-sm); overflow-x: auto;">
                            <table class="data-table db-data-table" style="width: 100%; min-width: 750px; font-size: 13px;" id="tableAudioStoryStats">
                                <thead>
                                    <tr>
                                        <th style="width: 50px; text-align: center;">STT</th>
                                        <th style="min-width: 240px;">Tên Bộ Truyện</th>
                                        <th style="width: 150px; text-align: center;">Số Chương Đã Có Audio</th>
                                        <th style="width: 140px; text-align: center;">Tổng Lượt Nghe</th>
                                        <th style="width: 140px; text-align: center;">Số Người Nghe</th>
                                        <th style="width: 120px; text-align: center;">Thao Tác</th>
                                    </tr>
                                </thead>
                                <tbody id="audioStoryStatsListBody">
                                    <tr>
                                        <td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);">
                                            Đang thống kê theo từng bộ truyện...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- 5. Phân trang -->
                        <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 16px; flex-wrap: wrap; gap: 10px;" id="audioLogsPaginationWrap">
                            <div style="font-size: 13px; color: var(--text-muted);" id="audioLogsPaginationInfo">
                                Hiển thị 0 / 0 lượt nghe
                            </div>
                            <div style="display: flex; gap: 6px;" id="audioLogsPaginationBtns">
                                <!-- Dynamic pagination buttons -->
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =================================================================
                     TAB: QUẢN LÝ DUNG LƯỢNG HỆ THỐNG (MỚI)
                     ================================================================= -->
                <section id="admTabStorage" class="dash-tab-pane">
                    <div class="adm-subview-panel">
                        <!-- 1. Header & Giới thiệu tính năng -->
                        <div class="db-splitter-container" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px 24px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 44px; height: 44px; border-radius: 10px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                        <i class="fa-solid fa-hard-drive"></i>
                                    </div>
                                    <div>
                                        <h3 style="margin: 0; font-size: 16.5px; font-weight: 700; color: var(--text-color);">Quản Lý & Phân Tích Dung Lượng Hệ Thống</h3>
                                        <p style="margin: 3px 0 0; font-size: 13px; color: var(--text-muted);">
                                            Theo dõi tổng dung lượng lưu trữ trên web, phân bổ audio, hình ảnh, văn bản và dung lượng chi tiết từng truyện, từng chương.
                                        </p>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                    <button type="button" class="btn btn-outline btn-sm" id="btnClearDiskCache" style="color: #ea580c; border-color: #fdba74; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;" title="Xóa các file tạm tmp và bộ nhớ đệm cache hệ thống để giải phóng ổ đĩa hosting">
                                        <i class="fa-solid fa-broom"></i> Xóa Ổ Đĩa Đệm
                                    </button>
                                    <button type="button" class="btn btn-outline btn-sm" id="btnCleanUnusedThumbnails" style="color: #8b5cf6; border-color: #c4b5fd; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;" title="Xóa các kích thước ảnh thumbnail thừa tự sinh (1536x, 2048x, scaled...)">
                                        <i class="fa-solid fa-images"></i> Dọn Thumbnail Thừa
                                    </button>
                                    <button type="button" class="btn btn-outline btn-sm" id="btnOptimizeImagesWebp" style="color: #0284c7; border-color: #7dd3fc; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;" title="Chuyển đổi và nén ảnh bìa sang định dạng WebP siêu nhẹ (tiết kiệm 60-80% dung lượng)">
                                        <i class="fa-solid fa-wand-magic-sparkles"></i> Nén Ảnh Sang WebP
                                    </button>
                                    <button type="button" class="btn btn-outline btn-sm" id="btnCompressAllAudioFromStorage" style="color: #16a34a; border-color: #86efac; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;" title="Quét và nén tất cả các file audio trên hosting xuống dung lượng thấp nhất">
                                        <i class="fa-solid fa-file-zipper"></i> Nén Toàn Bộ Audio Đã Tải Lên
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" id="btnRefreshStorageStats">
                                        <i class="fa-solid fa-arrow-rotate-right"></i> Làm mới dữ liệu
                                    </button>
                                </div>
                            </div>
                        </div>


                        <!-- 2. Thẻ KPI thống kê tổng quan dung lượng -->
                        <div class="adm-stat-cards-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
                            <!-- Card 1: Tổng dung lượng Web -->
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Tổng Dung Lượng Web</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-server"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #0284c7; margin-top: 6px;" id="statStorageGrandTotal">-- MB</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;" id="statStorageTotalFiles">Đang tính toán...</div>
                            </div>

                            <!-- Card 2: Dung lượng Audio -->
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Dung Lượng Audio</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #ecfeff; color: #0891b2; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-headphones"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #0891b2; margin-top: 6px;" id="statStorageAudioTotal">-- MB</div>
                                <div style="font-size: 12px; color: #0891b2; margin-top: 4px;" id="statStorageAudioCount">-- files (0%)</div>
                            </div>

                            <!-- Card 3: Dung lượng Hình ảnh -->
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Dung Lượng Hình Ảnh</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #f5f3ff; color: #8b5cf6; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-image"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #8b5cf6; margin-top: 6px;" id="statStorageImageTotal">-- MB</div>
                                <div style="font-size: 12px; color: #8b5cf6; margin-top: 4px;" id="statStorageImageCount">-- ảnh bìa & media (0%)</div>
                            </div>

                            <!-- Card 4: Văn bản & CSDL -->
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Văn Bản & Cơ Sở Dữ Liệu</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #f0fdf4; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-database"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #16a34a; margin-top: 6px;" id="statStorageDbTextTotal">-- MB</div>
                                <div style="font-size: 12px; color: #16a34a; margin-top: 4px;" id="statStorageDbTextCount">-- chương truyện</div>
                            </div>
                        </div>

                        <!-- 3. Thanh biểu đồ phân bổ dung lượng trực quan -->
                        <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px 22px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <span style="font-size: 13.5px; font-weight: 700; color: var(--text-color);"><i class="fa-solid fa-chart-pie" style="color:#0284c7;"></i> Tỷ Trọng Chiếm Dụng Ổ Đĩa Trên Hosting</span>
                                <span style="font-size: 12px; color: var(--text-muted);">Cập nhật theo thời gian thực</span>
                            </div>
                            <!-- Progress Bar Container -->
                            <div style="height: 18px; border-radius: 10px; background: #f1f5f9; display: flex; overflow: hidden; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1); margin-bottom: 12px;" id="storageDistributionBar">
                                <div id="barSegmentAudio" style="background: #0891b2; width: 0%; transition: width 0.6s ease;" title="Audio"></div>
                                <div id="barSegmentImage" style="background: #8b5cf6; width: 0%; transition: width 0.6s ease;" title="Hình ảnh"></div>
                                <div id="barSegmentDbText" style="background: #16a34a; width: 0%; transition: width 0.6s ease;" title="Văn bản & CSDL"></div>
                                <div id="barSegmentTrash" style="background: #ea580c; width: 0%; transition: width 0.6s ease;" title="Thùng rác"></div>
                                <div id="barSegmentOther" style="background: #94a3b8; width: 0%; transition: width 0.6s ease;" title="Khác"></div>
                            </div>
                            <!-- Legend -->
                            <div style="display: flex; flex-wrap: wrap; gap: 16px; font-size: 12px;">
                                <div style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; border-radius: 3px; background: #0891b2; display: inline-block;"></span> <span>Audio: <strong id="legendAudioPct">0%</strong> (<span id="legendAudioSize">0 MB</span>)</span></div>
                                <div style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; border-radius: 3px; background: #8b5cf6; display: inline-block;"></span> <span>Hình ảnh: <strong id="legendImagePct">0%</strong> (<span id="legendImageSize">0 MB</span>)</span></div>
                                <div style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; border-radius: 3px; background: #16a34a; display: inline-block;"></span> <span>Văn bản & CSDL: <strong id="legendDbTextPct">0%</strong> (<span id="legendDbTextSize">0 MB</span>)</span></div>
                                <div style="display: flex; align-items: center; gap: 6px;"><span style="width: 12px; height: 12px; border-radius: 3px; background: #ea580c; display: inline-block;"></span> <span>Thùng rác: <strong id="legendTrashPct">0%</strong> (<span id="legendTrashSize">0 MB</span>)</span></div>
                            </div>
                        </div>

                        <!-- 4. Thanh Sub-tab chuyển đổi chế độ xem -->
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                            <div class="adm-story-filter-pills" id="storageSubTabPills">
                                <button type="button" class="btn-story-filter-pill active" data-subtab="stories">
                                    <i class="fa-solid fa-book"></i> Dung Lượng Từng Truyện (<span id="storageTabStoriesCount">0</span>)
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-subtab="audios">
                                    <i class="fa-solid fa-headphones" style="color: #0891b2;"></i> Kho File Audio (<span id="storageTabAudiosCount">0</span>)
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-subtab="images">
                                    <i class="fa-solid fa-image" style="color: #8b5cf6;"></i> Kho File Hình Ảnh (<span id="storageTabImagesCount">0</span>)
                                </button>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <input type="text" id="storageSearchInput" class="form-input" placeholder="Tìm kiếm theo tên..." style="height: 32px; font-size: 12.5px; width: 220px;" />
                            </div>
                        </div>

                        <!-- 5.1 Khung xem 1: Dung lượng theo từng Truyện -->
                        <div id="storageViewStories" class="storage-subview">
                            <div class="table-responsive db-table-container">
                                <table class="data-table db-data-table" id="tableStorageStories" style="width: 100%; font-size: 13px;">
                                    <thead>
                                        <tr>
                                            <th style="width: 45px; text-align: center;">STT</th>
                                            <th style="width: 50px; text-align: center;">Bìa</th>
                                            <th style="min-width: 220px;">Tên Bộ Truyện</th>
                                            <th style="width: 100px; text-align: center;">Số Chương</th>
                                            <th style="width: 110px; text-align: center;">Ảnh Bìa</th>
                                            <th style="width: 110px; text-align: center;">Văn Bản</th>
                                            <th style="width: 130px; text-align: center;">Audio</th>
                                            <th style="width: 130px; text-align: center; color: #0284c7;">TỔNG DUNG LƯỢNG</th>
                                            <th style="width: 90px; text-align: center;">% Web</th>
                                            <th style="width: 150px; text-align: center;">Thao Tác</th>
                                        </tr>
                                    </thead>
                                    <tbody id="storageStoriesTbody">
                                        <tr>
                                            <td colspan="10" style="text-align: center; padding: 36px; color: var(--text-muted);">
                                                <i class="fa-solid fa-spinner fa-spin"></i> Đang tải dữ liệu dung lượng từng truyện...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 5.2 Khung xem 2: Kho File Audio -->
                        <div id="storageViewAudios" class="storage-subview" style="display: none;">
                            <div class="table-responsive db-table-container">
                                <table class="data-table db-data-table" id="tableStorageAudios" style="width: 100%; font-size: 13px;">
                                    <thead>
                                        <tr>
                                            <th style="width: 45px; text-align: center;">STT</th>
                                            <th>Tên File Audio</th>
                                            <th style="width: 120px; text-align: center;">Phân Loại</th>
                                            <th style="width: 120px; text-align: center;">Dung Lượng</th>
                                            <th style="width: 140px; text-align: center;">Ngày Tải Lên</th>
                                            <th style="min-width: 200px; text-align: center;">Nghe Thử</th>
                                            <th style="width: 120px; text-align: center;">Hành Động</th>
                                        </tr>
                                    </thead>
                                    <tbody id="storageAudiosTbody">
                                        <tr>
                                            <td colspan="7" style="text-align: center; padding: 36px; color: var(--text-muted);">
                                                <i class="fa-solid fa-spinner fa-spin"></i> Đang tải danh sách file audio...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- 5.3 Khung xem 3: Kho File Hình Ảnh -->
                        <div id="storageViewImages" class="storage-subview" style="display: none;">
                            <div class="table-responsive db-table-container">
                                <table class="data-table db-data-table" id="tableStorageImages" style="width: 100%; font-size: 13px;">
                                    <thead>
                                        <tr>
                                            <th style="width: 45px; text-align: center;">STT</th>
                                            <th style="width: 60px; text-align: center;">Xem Trước</th>
                                            <th>Tên File Ảnh</th>
                                            <th style="width: 120px; text-align: center;">Dung Lượng</th>
                                            <th style="width: 140px; text-align: center;">Ngày Tải Lên</th>
                                            <th style="width: 140px; text-align: center;">Hành Động</th>
                                        </tr>
                                    </thead>
                                    <tbody id="storageImagesTbody">
                                        <tr>
                                            <td colspan="6" style="text-align: center; padding: 36px; color: var(--text-muted);">
                                                <i class="fa-solid fa-spinner fa-spin"></i> Đang tải danh sách hình ảnh...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </section>

                <!-- =================================================================
                     TAB: QUẢN LÝ TEAM DỊCH (HÌNH 1)
                     ================================================================= -->
                <section id="admTabTeams" class="dash-tab-pane">
                    <div class="adm-subview-panel">
                        <!-- Box Form Thêm Nhóm Dịch Mới (toggle) -->
                        <div id="boxAdminCreateTeam" style="display: none; background: var(--pastel-green); padding: 18px; border-radius: var(--radius-md); border: 1.5px solid var(--primary-green); margin-bottom: 20px; box-shadow: var(--shadow-sm);">
                            <div style="font-weight: 700; font-size: 14px; color: var(--primary-green); margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between;">
                                <span><i class="fa-solid fa-people-group"></i> Thêm Nhóm Dịch Mới</span>
                                <button type="button" id="btnCloseCreateTeamBox" style="background: none; border: none; font-size: 16px; color: var(--text-muted); cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                            <form id="formAdminCreateTeam" style="display: grid; grid-template-columns: 1fr 2fr 130px; gap: 12px; align-items: flex-end;">
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 12px;">Tên Nhóm Dịch *</label>
                                    <input type="text" name="team_name" class="form-input" placeholder="Ví dụ: Cung Đấu Team" required />
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 12px;">Giới Thiệu / Mô Tả</label>
                                    <input type="text" name="team_desc" class="form-input" placeholder="Mô tả ngắn gọn về nhóm dịch..." />
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary btn-sm" id="btnSubmitCreateTeam" style="width: 100%; height: 38px;">
                                        <i class="fa-solid fa-check"></i> Tạo Nhóm
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Box Form Chỉnh Sửa Nhóm Dịch -->
                        <div id="boxAdminEditTeam" style="display: none; background: #eff6ff; padding: 18px; border-radius: var(--radius-md); border: 1.5px solid #3b82f6; margin-bottom: 20px; box-shadow: var(--shadow-sm);">
                            <div style="font-weight: 700; font-size: 14px; color: #1d4ed8; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between;">
                                <span><i class="fa-solid fa-pen-to-square"></i> Chỉnh Sửa Thông Tin Nhóm Dịch</span>
                                <button type="button" id="btnCloseEditTeamBox" style="background: none; border: none; font-size: 16px; color: var(--text-muted); cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                            <form id="formAdminEditTeam" style="display: grid; grid-template-columns: 1fr 2fr 130px; gap: 12px; align-items: flex-end;">
                                <input type="hidden" name="team_id" id="editTeamId" value="" />
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 12px;">Tên Nhóm Dịch *</label>
                                    <input type="text" name="team_name" id="editTeamName" class="form-input" required />
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 12px;">Giới Thiệu / Mô Tả</label>
                                    <input type="text" name="team_desc" id="editTeamDesc" class="form-input" />
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-primary btn-sm" id="btnSubmitEditTeam" style="width: 100%; height: 38px;">
                                        <i class="fa-solid fa-floppy-disk"></i> Lưu Thay Đổi
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- Table Danh Sách Team Dịch -->
                        <div class="table-responsive db-table-container">
                            <table class="data-table db-data-table" id="tableAdminTeams">
                                <thead>
                                    <tr>
                                        <th style="width: 45px; text-align: center;">STT</th>
                                        <th style="width: 65px; text-align: center;">ID</th>
                                        <th>Tên Nhóm Dịch</th>
                                        <th>Mô Tả / Giới Thiệu</th>
                                        <th style="width: 130px; text-align: center;">Số Truyện</th>
                                        <th style="width: 130px; text-align: center;">Tổng Lượt Xem</th>
                                        <th style="width: 140px; text-align: center;">Thao Tác</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $t_stt = 1;
                                    if (empty($teams_data)) : ?>
                                        <tr><td colspan="7" style="text-align: center; padding: 24px; color: var(--text-muted);">Chưa có nhóm dịch nào. Hãy bấm "Tạo Nhóm Dịch Mới" để thêm!</td></tr>
                                    <?php else :
                                        foreach ($teams_data as $tm) : ?>
                                            <tr class="adm-team-row" data-team-name="<?php echo esc_attr(mb_strtolower($tm['name'], 'UTF-8')); ?>">
                                                <td style="text-align: center; font-weight: 600; color: #64748b;"><?php echo $t_stt++; ?></td>
                                                <td style="text-align: center; font-family: monospace; font-weight: 700; color: #8b5cf6;">#<?php echo $tm['term_id']; ?></td>
                                                <td>
                                                    <strong style="color: var(--text-color); font-size: 14px;"><i class="fa-solid fa-people-group" style="color: #8b5cf6; margin-right: 6px;"></i> <?php echo esc_html($tm['name']); ?></strong>
                                                </td>
                                                <td>
                                                    <span style="font-size: 12.5px; color: var(--text-muted);"><?php echo esc_html($tm['description'] ?: 'Chưa có mô tả'); ?></span>
                                                </td>
                                                <td style="text-align: center;">
                                                    <span class="badge badge-green"><strong><?php echo $tm['stories_count']; ?></strong> bộ truyện</span>
                                                </td>
                                                <td style="text-align: center;">
                                                    <span style="font-weight: 700; color: #0284c7;"><i class="fa-solid fa-eye"></i> <?php echo number_format($tm['views']); ?></span>
                                                </td>
                                                <td style="text-align: center;">
                                                    <div style="display: flex; gap: 6px; justify-content: center;">
                                                        <button type="button" class="btn btn-outline btn-xs btn-edit-team-trigger" 
                                                            data-team-id="<?php echo $tm['term_id']; ?>" 
                                                            data-team-name="<?php echo esc_attr($tm['name']); ?>" 
                                                            data-team-desc="<?php echo esc_attr($tm['description']); ?>" 
                                                            title="Sửa thông tin nhóm">
                                                            Sửa
                                                        </button>
                                                        <button type="button" class="btn btn-outline btn-xs btn-delete-team-trigger" 
                                                            data-team-id="<?php echo $tm['term_id']; ?>" 
                                                            data-team-name="<?php echo esc_attr($tm['name']); ?>" 
                                                            style="color: #dc2626; border-color: #fca5a5;" 
                                                            title="Xóa nhóm dịch này">
                                                            Xóa
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach;
                                    endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- =================================================================
                     TAB: TÁCH TRUYỆN TỰ ĐỘNG (HÌNH 1)
                     ================================================================= -->
                <section id="admTabSplitter" class="dash-tab-pane">
                    <div class="adm-subview-panel">
                        <div class="db-splitter-container" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px; border-bottom: 1px solid var(--border-color); padding-bottom: 14px;">
                                <div style="width: 42px; height: 42px; border-radius: 10px; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                    <i class="fa-solid fa-scissors"></i>
                                </div>
                                <div>
                                    <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-color);">Công Cụ Tự Động Tách Truyện Thành Các Chương Nhỏ</h3>
                                    <p style="margin: 4px 0 0; font-size: 13px; color: var(--text-muted);">
                                        Hệ thống tự động phân tích và chia truyện thành các chương ~2,500 từ. <strong>Ngắt chuẩn xác ở dấu chấm cuối câu hoặc ngắt đoạn</strong>, không bao giờ bị đứt nửa chừng. Hỗ trợ sao chép từng chương hoặc tải file về máy.
                                    </p>
                                </div>
                            </div>

                            <form id="formChapterSplitter" enctype="multipart/form-data">
                                <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 20px;">
                                    <!-- 1. Upload File Box (Toàn chiều rộng) -->
                                    <div style="border: 2px dashed #cbd5e1; border-radius: var(--radius-md); padding: 16px 18px; text-align: center; background: #f8fafc; cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center; width: 100%; transition: all 0.2s ease;" id="splitterDropzone">
                                        <input type="file" id="splitterFileInput" name="story_file" accept=".txt,.doc,.docx,.pdf" style="display: none;" />
                                        <div style="font-size: 28px; color: #94a3b8; margin-bottom: 6px;"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                        <div style="font-weight: 600; font-size: 13px; color: var(--text-color); margin-bottom: 3px;" id="splitterFileNameDisplay">Kéo thả file truyện hoặc bấm vào đây để chọn file</div>
                                        <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 8px;">Hỗ trợ: <strong>.txt, .docx, .doc, .pdf</strong> (tối đa 20MB)</div>
                                        <button type="button" class="btn btn-secondary btn-xs" id="btnChooseSplitFile">
                                            <i class="fa-solid fa-folder-open"></i> Chọn file từ máy
                                        </button>
                                    </div>

                                    <!-- 2. Direct Textarea Paste (Cho phần dán nội dung xuống phía dưới theo Hình 2) -->
                                    <div style="width: 100%;">
                                        <label class="form-label" style="font-weight: 600; font-size: 13px; margin-bottom: 6px; display: block;">
                                            <i class="fa-solid fa-paste"></i> Hoặc dán trực tiếp nội dung truyện vào đây:
                                        </label>
                                        <textarea id="splitterRawText" name="raw_text" class="form-input" rows="5" placeholder="Dán toàn bộ văn bản truyện dài vào đây nếu bạn không muốn tải file lên..." style="width: 100%; resize: vertical; font-family: inherit; font-size: 13px; line-height: 1.6;"></textarea>
                                    </div>
                                </div>

                                <!-- 3. Options & Target Words (Cho phần random xuống phía dưới theo Hình 2) -->
                                <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-top: 14px; border-top: 1px solid var(--border-color); flex-wrap: wrap;">
                                    <div style="display: flex; flex-direction: column; gap: 6px;">
                                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                            <label for="splitterTargetWords" style="font-size: 13px; font-weight: 600; color: var(--text-color); white-space: nowrap;">
                                                <i class="fa-solid fa-sliders"></i> Số từ mục tiêu / chương:
                                            </label>
                                            <input type="number" id="splitterTargetWords" name="target_words" class="form-input" value="2500" min="500" max="15000" step="100" style="width: 110px; font-weight: 700; text-align: center;" />
                                        </div>
                                        <!-- Chú thích tự động random xuống phía dưới dòng chọn từ -->
                                        <div style="font-size: 12px; color: var(--text-muted); line-height: 1.5;">
                                            <i class="fa-solid fa-circle-info" style="color: var(--primary-green); margin-right: 4px;"></i> (Hệ thống tự động random ±150 từ và ngắt chuẩn tại dấu chấm câu kết thúc)
                                        </div>
                                    </div>

                                    <div style="margin-top: 4px;">
                                        <button type="submit" class="btn btn-primary" id="btnSubmitSplit" style="padding: 10px 24px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px;">
                                            <i class="fa-solid fa-scissors"></i> Bắt Đầu Tách Chương Tự Động
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Kết Quả Tách Chương (Initially Hidden) -->
                        <div id="splitterResultWrapper" style="display: none;">
                            <div style="display: flex; align-items: center; justify-content: space-between; background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 20px; margin-bottom: 18px; box-shadow: var(--shadow-sm); flex-wrap: wrap; gap: 12px;">
                                <div style="display: flex; align-items: center; gap: 20px;">
                                    <div>
                                        <span style="font-size: 12px; color: var(--text-muted); display: block;">Tổng số chương tách được:</span>
                                        <strong id="resTotalChapters" style="font-size: 20px; color: var(--primary-green);">0</strong>
                                    </div>
                                    <div style="width: 1px; height: 32px; background: var(--border-color);"></div>
                                    <div>
                                        <span style="font-size: 12px; color: var(--text-muted); display: block;">Tổng số từ phân tích:</span>
                                        <strong id="resTotalWords" style="font-size: 20px; color: #0284c7;">0</strong>
                                    </div>
                                    <div style="width: 1px; height: 32px; background: var(--border-color);"></div>
                                    <div>
                                        <span style="font-size: 12px; color: var(--text-muted); display: block;">Trung bình từ / chương:</span>
                                        <strong id="resAvgWords" style="font-size: 20px; color: #d97706;">0</strong>
                                    </div>
                                </div>

                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <button type="button" class="btn btn-secondary btn-sm" id="btnCopyAllChapters">
                                        <i class="fa-solid fa-copy"></i> Sao Chép Toàn Bộ
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm" id="btnDownloadAllChapters">
                                        <i class="fa-solid fa-file-arrow-down"></i> Tải Về Toàn Bộ (.txt)
                                    </button>
                                    <button type="button" class="btn btn-outline btn-sm" id="btnResetSplitterWorkspace" style="border-color: #cbd5e1; color: var(--text-color);" title="Làm mới form để tách file truyện mới">
                                        <i class="fa-solid fa-rotate-right"></i> Tách Nội Dung Mới
                                    </button>
                                </div>
                            </div>

                            <!-- Thanh Đăng Nhanh Chương Vào Truyện & Sửa Từ Nhạy Cảm -->
                            <div id="splitterQuickPublishBar"
                                 data-ajax-url="<?php echo esc_attr(wp_make_link_relative(admin_url('admin-ajax.php'))); ?>"
                                 data-nonce="<?php echo esc_attr(wp_create_nonce('muop_ajax_nonce')); ?>"
                                 style="background: #ffffff; border: 1.5px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 20px; margin-bottom: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-solid fa-bolt" style="color: var(--primary-green); font-size: 16px;"></i>
                                        <strong style="font-size: 14.5px; color: var(--text-main);">Đăng Nhanh Chương Vào Truyện (Không Cần Copy Qua Lại)</strong>
                                    </div>
                                    <span id="splitterSensitiveSummaryBadge" style="display: none; font-size: 12.5px; font-weight: 700; padding: 4px 10px; border-radius: 999px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;"></span>
                                </div>

                                <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end;">
                                    <div style="flex: 2 1 240px; min-width: 220px;">
                                        <label for="splitterTargetStorySelect" style="display: block; font-size: 12px; font-weight: 700; color: var(--text-muted); margin-bottom: 4px;">Chọn truyện cần thêm chương (*)</label>
                                        <select id="splitterTargetStorySelect" class="form-input" style="width: 100%; height: 38px; font-size: 13px;">
                                            <option value="">-- Chọn bộ truyện --</option>
                                            <?php if (!empty($all_published_stories) && is_array($all_published_stories)) : ?>
                                                <?php foreach ($all_published_stories as $st_opt) : ?>
                                                    <option value="<?php echo (int) $st_opt->ID; ?>">
                                                        <?php echo esc_html('#' . $st_opt->ID . ' — ' . $st_opt->post_title); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </div>

                                    <div style="flex: 0 0 120px;">
                                        <label for="splitterStartChapterNum" style="display: block; font-size: 12px; font-weight: 700; color: var(--text-muted); margin-bottom: 4px;">Từ số chương</label>
                                        <input type="number" id="splitterStartChapterNum" class="form-input" min="1" value="1" style="width: 100%; height: 38px; font-size: 13px;" />
                                    </div>

                                    <div style="flex: 0 0 150px;">
                                        <label for="splitterPublishStatus" style="display: block; font-size: 12px; font-weight: 700; color: var(--text-muted); margin-bottom: 4px;">Trạng thái đăng</label>
                                        <select id="splitterPublishStatus" class="form-input" style="width: 100%; height: 38px; font-size: 13px;">
                                            <option value="0">Xuất bản ngay</option>
                                            <option value="1">Lưu bản nháp</option>
                                        </select>
                                    </div>

                                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <button type="button" class="btn btn-secondary btn-sm" id="btnSplitterFixAllSensitive" style="height: 38px; white-space: nowrap;" title="Quét & thêm dấu chấm (.) vào toàn bộ từ nhạy cảm của tất cả các chương">
                                            <i class="fa-solid fa-shield-halved"></i> Sửa Từ Nhạy Cảm Toàn Bộ
                                        </button>
                                        <button type="button" class="btn btn-primary btn-sm" id="btnSplitterPublishAll" style="height: 38px; white-space: nowrap;">
                                            <i class="fa-solid fa-cloud-arrow-up"></i> Đăng Tất Cả Chương
                                        </button>
                                    </div>
                                </div>
                                <div id="splitterBulkProgress" style="display: none; margin-top: 10px; font-size: 12.5px; font-weight: 600; color: var(--primary-green);"></div>
                            </div>

                            <!-- List Chapters Grid/Cards -->
                            <div id="splitterChaptersList" style="display: flex; flex-direction: column; gap: 14px;">
                                <!-- Dynamically populated -->
                            </div>
                        </div>

                        <!-- Khu Vực Lịch Sử Tách Chương -->
                        <div class="db-splitter-history-card" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px 24px; box-shadow: var(--shadow-sm); margin-top: 24px;" id="splitterHistorySection">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--border-color); flex-wrap: wrap; gap: 10px;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 34px; height: 34px; border-radius: 8px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </div>
                                    <div>
                                        <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-color);">Lịch Sử Tách Chương</h4>
                                        <p style="margin: 2px 0 0; font-size: 12px; color: var(--text-muted);">Các phiên tách truyện được đồng bộ tự động trên tài khoản (máy tính &amp; điện thoại). Chỉ mất khi bạn chủ động bấm nút xóa.</p>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 8px;">
                                    <button type="button" class="btn btn-secondary btn-xs" id="btnClearSplitterHistory" style="color: #ef4444; border-color: #fecaca; background: #fff5f5;">
                                        <i class="fa-solid fa-trash-can"></i> Xóa toàn bộ lịch sử
                                    </button>
                                </div>
                            </div>

                            <!-- Bảng danh sách lịch sử -->
                            <div class="table-responsive db-table-container" style="overflow-x: auto; box-shadow: none; border: 1px solid var(--border-color); border-radius: var(--radius-sm);">
                                <table class="data-table" style="width: 100%; min-width: 820px; font-size: 13px;" id="tableSplitterHistory">
                                    <thead>
                                        <tr>
                                            <th style="width: 45px; text-align: center;">STT</th>
                                            <th style="min-width: 220px;">Tên File / Tiêu Đề</th>
                                            <th style="text-align: center; width: 105px;">Số Chương</th>
                                            <th style="text-align: center; width: 110px;">Tổng Số Từ</th>
                                            <th style="text-align: center; width: 110px;">TB Từ/Chương</th>
                                            <th style="text-align: center; width: 140px;">Thời Gian</th>
                                            <th style="text-align: center; width: 220px;">Hành Động</th>
                                        </tr>
                                    </thead>
                                    <tbody id="splitterHistoryListBody">
                                        <!-- Dynamically rendered via JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            <div id="splitterHistoryEmpty" style="display: none; padding: 28px; text-align: center; color: var(--text-muted); font-size: 13.5px;">
                                <i class="fa-solid fa-inbox" style="font-size: 28px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                                Chưa có lịch sử tách chương nào được lưu.
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =================================================================
                     TAB: LẤY TRUYỆN TỰ ĐỘNG VIVUTRUYEN.NET (MỚI)
                     ================================================================= -->
                <section id="admTabVivuCrawler" class="dash-tab-pane">
                    <div class="adm-subview-panel">
                        <!-- 1. Box Giới thiệu & Nhập link truyện -->
                        <div class="db-splitter-container" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px; border-bottom: 1px solid var(--border-color); padding-bottom: 16px;">
                                <div style="width: 44px; height: 44px; border-radius: 10px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                    <i class="fa-solid fa-cloud-arrow-down"></i>
                                </div>
                                <div>
                                    <h3 style="margin: 0; font-size: 16.5px; font-weight: 700; color: var(--text-color);">Công Cụ Lấy Crawl Tự Động (VivuTruyen.net)</h3>
                                    <p style="margin: 4px 0 0; font-size: 13px; color: var(--text-muted); line-height: 1.5;">
                                        Tự động thu thập thông tin truyện (Tên truyện, Tác giả, Thể loại, Trạng thái, Ảnh bìa, Văn án) và toàn bộ các chương từ website <code>vivutruyen.net</code>. Cho phép tải file hoàn chỉnh về máy (<strong>.txt</strong>), sao chép toàn bộ hoặc chuyển thẳng sang công cụ <strong>Tách truyện tự động</strong>.
                                    </p>
                                </div>
                            </div>

                            <form id="formVivuCrawler" onsubmit="return false;">
                                <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 18px;">
                                    <label for="vivuStoryUrl" style="font-weight: 600; font-size: 13.5px; color: var(--text-color); display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-link" style="color: #0284c7;"></i> Nhập link truyện trên VivuTruyen.net:
                                    </label>
                                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                        <input type="url" id="vivuStoryUrl" class="form-input" placeholder="Ví dụ: https://vivutruyen.net/chong-toi-phai-long-ban-than-toi/#google_vignette" style="flex: 1; min-width: 280px; font-size: 13.5px; padding: 10px 14px;" required />
                                        <button type="button" class="btn btn-primary" id="btnVivuFetchInfo" style="padding: 10px 22px; font-size: 14px; font-weight: 600; display: inline-flex; align-items: center; gap: 8px; background: #0284c7; border-color: #0284c7;">
                                            <i class="fa-solid fa-magnifying-glass"></i> 1. Phân Tích & Lấy Thông Tin
                                        </button>
                                    </div>
                                    <div style="font-size: 12px; color: var(--text-muted); display: flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-circle-info" style="color: #0284c7;"></i>
                                        <span>Hệ thống tự động lọc bỏ quảng cáo, tự động chuẩn hóa URL nếu dán link có chứa <code>#google_vignette</code> hoặc link chương lẻ.</span>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- 2. Box Preview Thông Tin Truyện & Danh Sách Chương -->
                        <div id="vivuStoryPreviewBox" style="display: none; background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border-color); padding-bottom: 14px; margin-bottom: 18px;">
                                <h4 style="margin: 0; font-size: 15.5px; font-weight: 700; color: var(--text-color); display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-book-bookmark" style="color: #0284c7;"></i> Thông Tin Bộ Truyện Đã Nhận Diện
                                </h4>
                                <span class="badge" id="vivuBadgeTotalChaps" style="background: #e0f2fe; color: #0369a1; font-weight: 700; font-size: 12.5px; padding: 4px 10px; border-radius: 6px;">
                                    0 Chương
                                </span>
                            </div>

                            <!-- Chi tiết truyện: Bìa + Thông tin -->
                            <div style="display: flex; gap: 20px; margin-bottom: 20px; flex-wrap: wrap;">
                                <div style="width: 140px; flex-shrink: 0; text-align: center;">
                                    <img id="vivuCoverImg" src="" alt="Bìa truyện" style="width: 100%; height: 195px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1; box-shadow: var(--shadow-sm); background: #f1f5f9;" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'140\' height=\'195\'><rect fill=\'%23e2e8f0\' width=\'100%25\' height=\'100%25\'/><text fill=\'%2394a3b8\' x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' font-size=\'14\'>Không có ảnh</text></svg>';" />
                                </div>
                                <div style="flex: 1; min-width: 260px; display: flex; flex-direction: column; gap: 8px;">
                                    <h3 id="vivuTitleDisplay" style="margin: 0; font-size: 18px; font-weight: 800; color: var(--text-color); line-height: 1.4;">Tên Truyện</h3>
                                    <div style="display: flex; flex-wrap: wrap; gap: 8px; font-size: 13px; margin: 4px 0;">
                                        <span class="badge" style="background: #f1f5f9; color: #334155; padding: 5px 10px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                            <i class="fa-solid fa-pen-nib" style="color: #64748b; margin-right: 4px;"></i> Tác giả: <strong id="vivuAuthorDisplay">...</strong>
                                        </span>
                                        <span class="badge" style="background: #f1f5f9; color: #334155; padding: 5px 10px; border-radius: 6px; border: 1px solid #e2e8f0;">
                                            <i class="fa-solid fa-tags" style="color: #64748b; margin-right: 4px;"></i> Thể loại: <strong id="vivuGenresDisplay">...</strong>
                                        </span>
                                        <span class="badge" id="vivuStatusBadge" style="background: #ecfdf5; color: #047857; padding: 5px 10px; border-radius: 6px; border: 1px solid #a7f3d0;">
                                            <i class="fa-solid fa-circle-check" style="margin-right: 4px;"></i> Trạng thái: <strong id="vivuStatusDisplay">...</strong>
                                        </span>
                                    </div>
                                    <div style="margin-top: 6px;">
                                        <label style="font-size: 12.5px; font-weight: 700; color: var(--text-muted); display: block; margin-bottom: 4px;">Văn án / Mô tả truyện:</label>
                                        <div id="vivuDescDisplay" style="max-height: 110px; overflow-y: auto; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 14px; font-size: 13px; line-height: 1.6; color: #334155; white-space: pre-line;">...</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Danh sách chương & Bộ chọn tải -->
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 20px;">
                                <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px; margin-bottom: 12px;">
                                    <div style="display: flex; align-items: center; gap: 12px;">
                                        <label style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 700; cursor: pointer; user-select: none;">
                                            <input type="checkbox" id="vivuSelectAllChaps" checked style="width: 16px; height: 16px; accent-color: #0284c7; cursor: pointer;" />
                                            <span>Chọn tất cả chương</span>
                                        </label>
                                        <span id="vivuSelectedChapsSummary" style="font-size: 12.5px; color: var(--text-muted);">
                                            (Đã chọn: <strong id="vivuSelectedCount" style="color: #0284c7;">0</strong> / <strong id="vivuTotalCount">0</strong> chương)
                                        </span>
                                    </div>

                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <label for="vivuBatchSize" style="font-size: 12.5px; color: var(--text-muted); white-space: nowrap;">Tốc độ tải:</label>
                                        <select id="vivuBatchSize" class="form-input" style="font-size: 12.5px; padding: 4px 10px; width: 140px;">
                                            <option value="2" selected>2 chương/lần</option>
                                            <option value="3">3 chương/lần (nhanh)</option>
                                            <option value="1">1 chương/lần (ổn định)</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Khung cuộn danh sách chương -->
                                <div id="vivuChaptersListContainer" style="max-height: 220px; overflow-y: auto; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 8px 12px;">
                                    <div id="vivuChaptersGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 6px;">
                                        <!-- Danh sách từng chương do JavaScript render -->
                                    </div>
                                </div>
                            </div>

                            <!-- Nút bắt đầu tải chương -->
                            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                                <button type="button" class="btn btn-secondary btn-sm" id="btnVivuCancelPreview">
                                    <i class="fa-solid fa-xmark"></i> Hủy Bỏ
                                </button>
                                <button type="button" class="btn btn-primary" id="btnVivuStartCrawl" style="padding: 10px 26px; font-size: 14px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; background: #0284c7; border-color: #0284c7;">
                                    <i class="fa-solid fa-cloud-arrow-down"></i> 2. Bắt Đầu Tải Toàn Bộ Nội Dung Chương
                                </button>
                            </div>
                        </div>

                        <!-- 3. Thanh tiến trình tải thời gian thực -->
                        <div id="vivuProgressBox" style="display: none; background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 22px 24px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
                                <div style="display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 14px; color: var(--text-color);">
                                    <i class="fa-solid fa-circle-notch fa-spin" style="color: #0284c7;"></i>
                                    <span id="vivuProgressStatusText">Đang bắt đầu tải dữ liệu...</span>
                                </div>
                                <span id="vivuProgressPercentText" style="font-weight: 800; font-size: 15px; color: #0284c7;">0%</span>
                            </div>

                            <div style="background: #e2e8f0; border-radius: 10px; height: 16px; overflow: hidden; width: 100%; margin-bottom: 8px;">
                                <div id="vivuProgressBar" style="height: 100%; width: 0%; background: linear-gradient(90deg, #0284c7, #38bdf8); border-radius: 10px; transition: width 0.25s ease;"></div>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 12.5px; color: var(--text-muted);">
                                <span id="vivuProgressDetail">Đang chuẩn bị gửi request...</span>
                                <button type="button" class="btn btn-secondary btn-xs" id="btnVivuStopCrawl" style="font-size: 11.5px; padding: 2px 8px;">
                                    <i class="fa-solid fa-pause"></i> Tạm dừng tải
                                </button>
                            </div>
                        </div>

                        <!-- 4. Box Kết Quả & Thao Tác Xuất File / Chuyển Tách Truyện -->
                        <div id="vivuResultBox" style="display: none; background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border-color); padding-bottom: 16px; margin-bottom: 18px; flex-wrap: wrap; gap: 12px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 42px; height: 42px; border-radius: 10px; background: #dcfce7; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 22px;">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </div>
                                    <div>
                                        <h3 style="margin: 0; font-size: 16.5px; font-weight: 700; color: #15803d;" id="vivuResultTitle">
                                            Đã Thu Thập Hoàn Tất Toàn Bộ Truyện!
                                        </h3>
                                        <p style="margin: 3px 0 0; font-size: 13px; color: var(--text-muted);" id="vivuResultStats">
                                            Đã tải thành công 0/0 chương. Tổng cộng 0 từ.
                                        </p>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <!-- Nút 1: Tải File .txt -->
                                    <button type="button" class="btn btn-primary" id="btnVivuDownloadTxt" style="padding: 10px 20px; font-size: 14px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; background: #16a34a; border-color: #16a34a; color: #ffffff;">
                                        <i class="fa-solid fa-file-arrow-down"></i> Tải File Văn Bản (.txt)
                                    </button>
                                    <!-- Nút 2: Chuyển Sang Tách Truyện Tự Động -->
                                    <button type="button" class="btn btn-primary" id="btnVivuSendToSplitter" style="padding: 10px 20px; font-size: 14px; font-weight: 700; display: inline-flex; align-items: center; gap: 8px; background: #f59e0b; border-color: #d97706; color: #ffffff;">
                                        <i class="fa-solid fa-scissors"></i> Chuyển Sang Tách Truyện Tự Động
                                    </button>
                                    <!-- Nút 3: Sao Chép Toàn Bộ -->
                                    <button type="button" class="btn btn-secondary" id="btnVivuCopyAll" style="padding: 10px 18px; font-size: 13.5px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-copy"></i> Sao Chép Toàn Bộ
                                    </button>
                                </div>
                            </div>

                            <!-- Khung xem trước nội dung file hoàn chỉnh -->
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
                                    <label for="vivuPreviewTextarea" style="font-weight: 700; font-size: 13px; color: var(--text-color); margin: 0;">
                                        <i class="fa-solid fa-file-lines" style="color: #0284c7; margin-right: 4px;"></i> Xem Trước Toàn Bộ Nội Dung File:
                                    </label>
                                    <span style="font-size: 12px; color: var(--text-muted);" id="vivuFileSizeEstimate">Độ dài: ~0 ký tự</span>
                                </div>
                                <textarea id="vivuPreviewTextarea" class="form-input" rows="12" readonly style="width: 100%; font-family: 'Consolas', 'Monaco', monospace; font-size: 12.5px; line-height: 1.6; background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px;"></textarea>
                            </div>
                        </div>

                        <!-- 5. Bảng Lịch Sử Lấy Truyện Vivu (Lưu cục bộ) -->
                        <div class="db-splitter-container" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 22px 24px; box-shadow: var(--shadow-sm);">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; border-bottom: 1px solid var(--border-color); padding-bottom: 12px;">
                                <h3 style="margin: 0; font-size: 15.5px; font-weight: 700; color: var(--text-color); display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-clock-rotate-left" style="color: #0284c7;"></i> Lịch Sử Lấy Crawl Tự Động Gần Đây
                                </h3>
                                <button type="button" class="btn btn-secondary btn-xs" id="btnClearVivuHistory">
                                    <i class="fa-solid fa-trash-can"></i> Xóa tất cả lịch sử
                                </button>
                            </div>

                            <div class="table-responsive db-table-container" style="overflow-x: auto; box-shadow: none; border: 1px solid var(--border-color); border-radius: var(--radius-sm);">
                                <table class="data-table" style="width: 100%; min-width: 820px; font-size: 13px;" id="tableVivuHistory">
                                    <thead>
                                        <tr>
                                            <th style="width: 45px; text-align: center;">STT</th>
                                            <th style="min-width: 220px;">Tên Truyện</th>
                                            <th style="min-width: 120px;">Tác Giả</th>
                                            <th style="text-align: center; width: 100px;">Số Chương</th>
                                            <th style="text-align: center; width: 110px;">Tổng Từ</th>
                                            <th style="text-align: center; width: 140px;">Thời Gian Lấy</th>
                                            <th style="text-align: center; width: 220px;">Hành Động</th>
                                        </tr>
                                    </thead>
                                    <tbody id="vivuHistoryListBody">
                                        <!-- Dynamically rendered via JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            <div id="vivuHistoryEmpty" style="display: none; padding: 28px; text-align: center; color: var(--text-muted); font-size: 13.5px;">
                                <i class="fa-solid fa-inbox" style="font-size: 28px; margin-bottom: 8px; display: block; opacity: 0.5;"></i>
                                Chưa có lịch sử lấy truyện nào được lưu.
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =================================================================
                     TAB 2: QUẢN LÝ NGƯỜI DÙNG (MASTER LIST + HIERARCHICAL DETAIL VIEW)
                     ================================================================= -->
                <section id="admTabUsers" class="dash-tab-pane">

                    <!-- STATE 1: BẢNG DANH SÁCH TẤT CẢ USER (MASTER LIST) -->
                    <div id="admUserMasterView" class="adm-subview-panel">
                        <!-- Box Form Thêm Người Dùng Mới (toggle ẩn/hiện) -->
                        <div id="boxAdminCreateUser" style="display: none; background: var(--pastel-green); padding: 18px; border-radius: var(--radius-md); border: 1.5px solid var(--primary-green); margin-bottom: 20px; box-shadow: var(--shadow-sm);">
                            <div style="font-weight: 700; font-size: 14px; color: var(--primary-green); margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between;">
                                <span><i class="fa-solid fa-user-plus"></i> Thêm Tài Khoản Người Dùng Mới</span>
                                <button type="button" id="btnCloseCreateUserBox" style="background: none; border: none; font-size: 16px; color: var(--text-muted); cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                            <form id="formAdminCreateUser" style="display: grid; grid-template-columns: repeat(4, 1fr) 130px; gap: 12px; align-items: flex-end;">
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 12px;">Tên Hiển Thị</label>
                                    <input type="text" name="name" class="form-input" placeholder="Họ và tên" required />
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 12px;">Email</label>
                                    <input type="email" name="email" class="form-input" placeholder="user@example.com" required />
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 12px;">Mật Khẩu</label>
                                    <input type="text" name="password" class="form-input" placeholder="Mật khẩu tạo mới" required />
                                </div>
                                <div class="form-group" style="margin: 0;">
                                    <label class="form-label" style="font-size: 12px;">Vai Trò</label>
                                    <select name="role" class="form-input">
                                        <option value="doc_gia">Độc Giả</option>
                                        <option value="dich_gia">Dịch Giả</option>
                                        <option value="administrator">Quản Trị Viên</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary" style="height: 38px;">
                                    <i class="fa-solid fa-plus"></i> Lưu User
                                </button>
                            </form>
                        </div>

                        <!-- Bảng Dữ Liệu Tất Cả Người Dùng (Căn chỉnh chuẩn đẹp, có nút kéo qua lại) -->
                        <div class="db-table-scroll-wrapper" style="position: relative;">
                            <div class="table-responsive db-table-container">
                                <table class="data-table db-data-table" id="tableAdminUsers">
                                    <thead>
                                        <tr>
                                            <th style="width: 45px; text-align: center;">STT</th>
                                            <th style="width: 55px; text-align: center;">ID</th>
                                            <th style="width: 50px; text-align: center;">Avatar</th>
                                            <th style="min-width: 150px; text-align: left;">Tên Hiển Thị</th>
                                            <th style="min-width: 125px; text-align: left;">Username</th>
                                            <th style="min-width: 175px; text-align: left;">Email</th>
                                            <th style="min-width: 170px; text-align: center;">Mật Khẩu</th>
                                            <th style="min-width: 130px; text-align: center;">Vai Trò</th>
                                            <th style="min-width: 110px; text-align: center;">Ngày Đăng Ký</th>
                                            <th style="min-width: 125px; text-align: center;">Trạng Thái</th>
                                            <th style="width: 65px; text-align: center;">Hành Động</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $u_stt = 1;
                                        foreach ($all_users as $u) : 
                                            $roles = (array) $u->roles;
                                            if (in_array('administrator', $roles, true)) {
                                                $r = 'administrator';
                                            } elseif (in_array('dich_gia', $roles, true)) {
                                                $r = 'dich_gia';
                                            } else {
                                                $r = 'doc_gia';
                                            }
                                            $is_locked = (bool) get_user_meta($u->ID, '_muop_account_locked', true);
                                            $u_avatar = get_user_meta($u->ID, 'muop_user_avatar', true);
                                            $u_avatar = function_exists('muop_normalize_url') ? muop_normalize_url($u_avatar) : $u_avatar;
                                        ?>
                                            <tr class="adm-user-row"
                                                id="adminUserRow_<?php echo $u->ID; ?>"
                                                data-user-id="<?php echo $u->ID; ?>"
                                                data-name="<?php echo esc_attr(mb_strtolower($u->display_name, 'UTF-8')); ?>"
                                                data-username="<?php echo esc_attr(mb_strtolower($u->user_login, 'UTF-8')); ?>"
                                                data-email="<?php echo esc_attr(mb_strtolower($u->user_email, 'UTF-8')); ?>"
                                                data-role="<?php echo esc_attr($r); ?>"
                                                data-status="<?php echo $is_locked ? 'locked' : 'active'; ?>">
                                                
                                                <!-- Cột STT -->
                                                <td style="text-align: center; color: var(--text-muted); font-weight: 600;">
                                                    <?php echo $u_stt++; ?>
                                                </td>

                                                <!-- Cột ID -->
                                                <td style="text-align: center; font-weight: 700; color: #0284c7;">
                                                    #<?php echo $u->ID; ?>
                                                </td>

                                                <!-- Cột Avatar -->
                                                <td style="text-align: center;">
                                                    <div class="db-user-avatar-small">
                                                        <?php if ($u_avatar) : ?>
                                                            <img src="<?php echo esc_url($u_avatar); ?>" alt="Avatar" />
                                                        <?php else : ?>
                                                            <span><?php echo esc_html(strtoupper(substr($u->display_name, 0, 1))); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>

                                                <!-- Cột Tên Hiển Thị -->
                                                <td>
                                                    <strong class="col-user-displayname" style="color: var(--text-main); font-weight: 700; white-space: nowrap;">
                                                        <?php echo esc_html($u->display_name); ?>
                                                    </strong>
                                                </td>

                                                <!-- Cột Username -->
                                                <td>
                                                    <code class="col-user-login" style="background: var(--pastel-green); color: var(--primary-green); padding: 3px 8px; border-radius: 4px; font-size: 13px; font-weight: 600; white-space: nowrap;">@<?php echo esc_html($u->user_login); ?></code>
                                                </td>

                                                <!-- Cột Email -->
                                                <td>
                                                    <span class="db-user-email col-user-email" style="white-space: nowrap;"><?php echo esc_html($u->user_email); ?></span>
                                                </td>

                                                <!-- Cột Mật Khẩu (MỚI) -->
                                                <td class="col-user-password-cell" id="userPassCell_<?php echo $u->ID; ?>" style="text-align: center; white-space: nowrap;">
                                                    <?php 
                                                    $u_pass_saved = get_user_meta($u->ID, '_admin_temp_password', true);
                                                    if (!empty($u_pass_saved)) : ?>
                                                        <div class="user-pass-inline-wrap">
                                                            <input type="password" readonly value="<?php echo esc_attr($u_pass_saved); ?>" class="input-user-pass-inline" />
                                                            <button type="button" class="btn-toggle-inline-pass" title="Hiện / Ẩn mật khẩu">
                                                                <i class="fa-regular fa-eye"></i>
                                                            </button>
                                                            <button type="button" class="btn-copy-inline-pass" data-pass="<?php echo esc_attr($u_pass_saved); ?>" title="Sao chép mật khẩu">
                                                                <i class="fa-regular fa-copy"></i>
                                                            </button>
                                                            <button type="button" class="btn-inline-change-pass btn-action-manage-user-pass" 
                                                                    data-user-id="<?php echo $u->ID; ?>"
                                                                    data-user-login="<?php echo esc_attr($u->user_login); ?>"
                                                                    data-display-name="<?php echo esc_attr($u->display_name); ?>"
                                                                    data-email="<?php echo esc_attr($u->user_email); ?>"
                                                                    title="Đổi mật khẩu tài khoản này">
                                                                <i class="fa-solid fa-pen"></i>
                                                            </button>
                                                        </div>
                                                    <?php else : ?>
                                                        <div class="user-pass-inline-wrap">
                                                            <input type="password" readonly value="••••••••" class="input-user-pass-inline" style="opacity: 0.6;" />
                                                            <button type="button" class="btn-inline-change-pass btn-action-manage-user-pass" 
                                                                    data-user-id="<?php echo $u->ID; ?>"
                                                                    data-user-login="<?php echo esc_attr($u->user_login); ?>"
                                                                    data-display-name="<?php echo esc_attr($u->display_name); ?>"
                                                                    data-email="<?php echo esc_attr($u->user_email); ?>"
                                                                    title="Bấm để đặt mật khẩu cho tài khoản này">
                                                                <i class="fa-solid fa-key" style="color: #f59e0b;"></i>
                                                            </button>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>

                                                <!-- Cột Vai Trò Inline Selector -->
                                                <td style="text-align: center; white-space: nowrap;">
                                                    <select class="form-input db-role-select col-user-role-select" onchange="jQuery(this).trigger('change_role', [<?php echo $u->ID; ?>, this.value]);">
                                                        <option value="doc_gia" <?php selected($r, 'doc_gia'); ?>>Độc Giả</option>
                                                        <option value="dich_gia" <?php selected($r, 'dich_gia'); ?>>Dịch Giả</option>
                                                        <option value="administrator" <?php selected($r, 'administrator'); ?>>Quản Trị Viên</option>
                                                    </select>
                                                </td>

                                                <!-- Cột Ngày Đăng Ký -->
                                                <td style="text-align: center; white-space: nowrap;">
                                                    <span class="db-registered-date"><?php echo date('d/m/Y', strtotime($u->user_registered)); ?></span>
                                                </td>

                                                <!-- Cột Trạng Thái -->
                                                <td class="col-user-status-cell" style="text-align: center; white-space: nowrap;">
                                                    <?php if ($is_locked) : ?>
                                                        <span class="user-status-badge status-badge-locked"><i class="fa-solid fa-lock"></i> Đã khóa</span>
                                                    <?php else : ?>
                                                        <span class="user-status-badge status-badge-active"><i class="fa-solid fa-circle-check"></i> Hoạt động</span>
                                                    <?php endif; ?>
                                                </td>

                                                <!-- Cột Hành Động (Dấu 3 chấm dọc: Sửa, Xóa, Khóa, Chi tiết) -->
                                                <td style="text-align: center; white-space: nowrap;">
                                                <div class="story-actions-dropdown user-actions-dropdown">
                                                    <button type="button" class="btn-story-dropdown-trigger btn-user-dropdown-trigger" title="Tác vụ người dùng" data-user-id="<?php echo $u->ID; ?>">
                                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                                    </button>
                                                    <div class="story-dropdown-menu">
                                                        <!-- 1. Sửa -->
                                                        <button type="button" class="story-dropdown-item btn-action-edit-user"
                                                            data-user-id="<?php echo $u->ID; ?>"
                                                            data-user-login="<?php echo esc_attr($u->user_login); ?>"
                                                            data-display-name="<?php echo esc_attr($u->display_name); ?>"
                                                            data-email="<?php echo esc_attr($u->user_email); ?>"
                                                            data-role="<?php echo esc_attr($r); ?>">
                                                            <i class="fa-solid fa-pen-to-square" style="color: #0284c7;"></i> Sửa
                                                        </button>

                                                        <!-- 2. Sửa, xem mật khẩu (MỚI) -->
                                                        <button type="button" class="story-dropdown-item btn-action-manage-user-pass"
                                                            data-user-id="<?php echo $u->ID; ?>"
                                                            data-user-login="<?php echo esc_attr($u->user_login); ?>"
                                                            data-display-name="<?php echo esc_attr($u->display_name); ?>"
                                                            data-email="<?php echo esc_attr($u->user_email); ?>">
                                                            <i class="fa-solid fa-key" style="color: #f59e0b;"></i> Sửa, xem mật khẩu
                                                        </button>

                                                        <?php if ($u->ID != get_current_user_id()) : ?>
                                                            <!-- 2. Xóa -->
                                                            <button type="button" class="story-dropdown-item item-danger btn-action-confirm-delete-user"
                                                                data-user-id="<?php echo $u->ID; ?>"
                                                                data-name="<?php echo esc_attr($u->display_name); ?>">
                                                                <i class="fa-solid fa-trash-can" style="color: #dc2626;"></i> Xóa
                                                            </button>

                                                            <!-- 3. Khóa / Mở khóa tài khoản (Xác nhận trước khi thực hiện) -->
                                                            <button type="button" class="story-dropdown-item btn-action-confirm-toggle-lock"
                                                                data-user-id="<?php echo $u->ID; ?>"
                                                                data-name="<?php echo esc_attr($u->display_name); ?>"
                                                                data-locked="<?php echo $is_locked ? '1' : '0'; ?>">
                                                                <i class="fa-solid <?php echo $is_locked ? 'fa-unlock' : 'fa-lock'; ?>" style="color: #ea580c;"></i>
                                                                <span class="user-lock-toggle-label"><?php echo $is_locked ? 'Mở khóa tài khoản' : 'Khóa tài khoản'; ?></span>
                                                            </button>
                                                        <?php endif; ?>

                                                        <div class="story-dropdown-divider" style="margin: 4px 0; border-top: 1px solid var(--border-color);"></div>

                                                        <!-- 4. Chi tiết (hiển thị popup có tất cả thông tin của user) -->
                                                        <button type="button" class="story-dropdown-item btn-action-user-full-details"
                                                            data-user-id="<?php echo $u->ID; ?>">
                                                            <i class="fa-solid fa-id-card" style="color: var(--primary-green);"></i> Chi tiết
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        </div>
                    </div>

                    <!-- STATE 2: HIỂN THỊ CHI TIẾT CỤ THỂ CỦA USER ĐƯỢC CHỌN (DETAIL HIERARCHICAL VIEW) -->
                    <div id="admUserDetailView" class="adm-subview-panel" style="display: none;">
                        <!-- Thanh Điều Hướng Quay Lại -->
                        <div class="adm-detail-navigation">
                            <button type="button" class="btn btn-secondary btn-sm" id="btnBackToUserMaster">
                                <i class="fa-solid fa-arrow-left"></i> Quay lại danh sách tất cả người dùng
                            </button>
                            <div class="adm-detail-nav-title">
                                <i class="fa-solid fa-id-card-clip" style="color: var(--primary-green);"></i> Đang xem chi tiết thông tin tài khoản người dùng
                            </div>
                        </div>

                        <!-- Card Thông Tin Chi Tiết Hồ Sơ User -->
                        <div class="db-detail-header-card" id="userDetailHeaderCard">
                            <div class="db-user-avatar-large" id="userDetailAvatarBox">
                                <span id="userDetailAvatarChar">U</span>
                            </div>
                            <div class="db-detail-info-box">
                                <div class="db-detail-title-row">
                                    <h2 class="db-detail-title" id="userDetailDisplayName">...</h2>
                                    <div class="db-detail-badges" id="userDetailBadges">
                                        <!-- User badges -->
                                    </div>
                                </div>

                                <div class="db-detail-meta-grid">
                                    <div><i class="fa-solid fa-at"></i> <strong>Username:</strong> <span id="userDetailLogin">--</span></div>
                                    <div><i class="fa-solid fa-envelope"></i> <strong>Email:</strong> <span id="userDetailEmail">--</span></div>
                                    <div><i class="fa-solid fa-fingerprint"></i> <strong>ID:</strong> <span id="userDetailId">--</span></div>
                                    <div><i class="fa-solid fa-calendar-days"></i> <strong>Đăng ký:</strong> <span id="userDetailRegistered">--</span></div>
                                    <div><i class="fa-solid fa-book"></i> <strong>Số bộ truyện:</strong> <span id="userDetailTotalStories">0</span></div>
                                    <div><i class="fa-solid fa-eye"></i> <strong>Lượt xem tháng:</strong> <span id="userDetailViewsMonth">0</span></div>
                                </div>

                                <!-- Box Thông Tin Tài Khoản Ngân Hàng (Nếu Có) -->
                                <div class="db-bank-info-box" id="userDetailBankBox">
                                    <div class="db-bank-title"><i class="fa-solid fa-building-columns"></i> Thông Tin Ngân Hàng Nhận Nhuận Bút:</div>
                                    <div class="db-bank-details" id="userDetailBankText">Chưa cập nhật thông tin ngân hàng</div>
                                </div>

                                <!-- Thanh Hành Động Thao Tác Với User -->
                                <div class="db-detail-actions-row">
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <label style="font-size: 12.5px; font-weight: 600;">Đổi quyền:</label>
                                        <select id="selectDetailUserRole" class="form-input" style="height: 32px; font-size: 12.5px; width: 140px;">
                                            <option value="doc_gia">Độc Giả</option>
                                            <option value="dich_gia">Dịch Giả</option>
                                            <option value="administrator">Quản Trị Viên</option>
                                        </select>
                                    </div>
                                    <button type="button" class="btn btn-outline btn-sm" id="btnDetailToggleLockUser" data-user-id="">
                                        <i class="fa-solid fa-lock"></i> Khóa Tài Khoản
                                    </button>
                                    <button type="button" class="btn btn-outline btn-sm btn-action-manage-user-pass" id="btnDetailChangeUserPass"
                                        data-user-id=""
                                        data-user-login=""
                                        data-display-name=""
                                        data-email=""
                                        style="border-color: #f59e0b; color: #d97706;">
                                        <i class="fa-solid fa-key"></i> Sửa, xem mật khẩu
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- BẢNG PHÂN CẤP CHI TIẾT TRUYỆN ĐÃ ĐĂNG CỦA USER NÀY (CHILD SUB-TABLE) -->
                        <div class="db-subtable-wrapper">
                            <div class="db-subtable-header">
                                <div class="db-subtable-title">
                                    <i class="fa-solid fa-book-bookmark"></i>
                                    <span>Danh Sách Truyện Do Dịch Giả / Người Dùng Này Đăng Tải (<strong id="userDetailStoriesCount">0</strong> bộ)</span>
                                </div>
                            </div>

                            <div class="table-responsive db-table-container">
                                <table class="data-table db-data-table" id="tableUserDetailStories">
                                    <thead>
                                        <tr>
                                            <th>Tên Truyện</th>
                                            <th style="width: 120px;">Trạng Thái</th>
                                            <th style="width: 110px;">Số Chương</th>
                                            <th style="width: 130px;">Views Tháng</th>
                                            <th style="width: 130px;">Tổng Views</th>
                                            <th style="width: 150px;">Nhuận Bút Tạm Tính</th>
                                            <th style="width: 140px; text-align: center;">Thao Tác</th>
                                        </tr>
                                    </thead>
                                    <tbody id="userDetailStoriesTbody">
                                        <!-- Loaded dynamically -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =================================================================
                     TAB 3: LINK SHOPEE & TIKTOK + THỐNG KÊ CLICKS
                     ================================================================= -->
                <section id="admTabAffiliate" class="dash-tab-pane">
                    <div id="affiliateAlert" class="alert-box"></div>

                    <div style="display: flex; flex-direction: column; gap: 20px; margin-bottom: 24px;">
                        <!-- Form Cấu hình Link -->
                        <div style="background: var(--pastel-green); padding: 20px; border-radius: var(--radius-md); border: 1px solid var(--border-color);">
                            <h3 style="font-size: 15px; font-weight: 700; color: var(--primary-green); margin-bottom: 14px;">
                                <i class="fa-solid fa-gear"></i> Cài Đặt Liên Kết Tiếp Thị (Affiliate Links)
                            </h3>

                            <form id="formUpdateAffiliateLinks">
                                <div class="form-group">
                                    <label class="form-label" style="font-size: 12.5px;">
                                        <i class="fa-solid fa-bag-shopping" style="color: #EE4D2D;"></i> Link Shopee 1 (Mặc định)
                                    </label>
                                    <input type="url" name="shopee_url" class="form-input" value="<?php echo esc_url($current_shopee_url); ?>" required />
                                    <small style="color: var(--text-muted); font-size: 11px; display: block; margin-top: 3px;">
                                        Độc giả phải click link này để mở khóa đọc tiếp (xuất hiện ở các lượt 1, 3, 5...).
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" style="font-size: 12.5px;">
                                        <i class="fa-solid fa-bag-shopping" style="color: #FF7043;"></i> Link Shopee 2 (Luân phiên / Xen kẽ)
                                    </label>
                                    <input type="url" name="shopee_url_2" class="form-input" placeholder="https://s.shopee.vn/... (Tùy chọn)" value="<?php echo esc_url($current_shopee_url_2); ?>" />
                                    <small style="color: var(--text-muted); font-size: 11px; display: block; margin-top: 3px;">
                                        Tự động đổi xen kẽ với Link 1 (lần đầu xuất hiện link 1, lần sau xuất hiện link 2). Để trống nếu chỉ dùng 1 link.
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" style="font-size: 12.5px;">
                                        <i class="fa-brands fa-tiktok" style="color: #212121;"></i> Link TikTok Shop
                                    </label>
                                    <input type="url" name="tiktok_url" class="form-input" value="<?php echo esc_url($current_tiktok_url); ?>" required />
                                    <small style="color: var(--text-muted); font-size: 11px; display: block; margin-top: 3px;">
                                        Kích hoạt chuyển hướng nền khi tương tác.
                                    </small>
                                </div>

                                <div class="form-group">
                                    <label class="form-label" style="font-size: 12.5px;">
                                        <i class="fa-solid fa-clock-rotate-left" style="color: #4A148C;"></i> Thời Gian Giãn Cách Nhảy Link TikTok (Phút)
                                    </label>
                                    <input type="number" name="tiktok_cooldown_minutes" class="form-input" min="1" max="1440" value="<?php echo esc_attr($current_tiktok_cooldown); ?>" required />
                                    <small style="color: var(--text-muted); font-size: 11px; display: block; margin-top: 3px;">
                                        Hạn chế tần suất: Sau khi nhảy 1 lần, hệ thống sẽ chờ đúng số phút này (mặc định 7 phút) mới cho nhảy tiếp lần nữa.
                                    </small>
                                </div>

                                <button type="submit" class="btn btn-primary" style="margin-top: 4px; padding: 7px 16px; font-size: 13px;">
                                    <i class="fa-solid fa-floppy-disk"></i> Lưu Cấu Hình Link
                                </button>
                            </form>
                        </div>

                        <!-- BÁO CÁO THỐNG KÊ LƯỢT CLICK THEO NGÀY (HÌNH 1: TỔNG CLICK HÔM NAY, CHI TIẾT CẢ 3 LINK & CÁC NGÀY TRƯỚC ĐÓ) -->
                        <div class="adm-card aff-daily-card" style="background: var(--bg-card); padding: 22px; border-radius: var(--radius-md); border: 1.5px solid var(--border-color); box-shadow: var(--shadow-sm);">
                            <!-- Header & Bộ Chọn Ngày -->
                            <div class="daily-filter-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px; margin-bottom: 18px; padding-bottom: 16px; border-bottom: 1px solid var(--border-light);">
                                <div>
                                    <h3 class="daily-section-title" style="font-size: 16px; font-weight: 700; color: var(--primary-green); margin: 0; display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-solid fa-chart-pie"></i> Thống Kê Lượt Click Vào Link Theo Ngày
                                    </h3>
                                    <p class="daily-section-desc" style="font-size: 12.5px; color: var(--text-muted); margin: 4px 0 0;">
                                        Theo dõi tổng số lượt nhấp hôm nay, chi tiết cả 3 link tiếp thị (Shopee 1, Shopee 2, TikTok) và xem lại các ngày trước đó.
                                    </p>
                                </div>
                                <div class="daily-filter-controls-wrap" style="display: flex; align-items: center; flex-wrap: wrap; gap: 8px;">
                                    <div class="daily-filter-top-row" style="display: flex; align-items: center; gap: 8px;">
                                        <div class="daily-date-input-wrap" style="display: flex; align-items: center; gap: 6px; background: #f8fafc; border: 1px solid var(--border-color); padding: 4px 10px; border-radius: var(--radius-sm);">
                                            <i class="fa-regular fa-calendar" style="color: var(--primary-green); font-size: 13px;"></i>
                                            <input type="date" id="affiliateDailyDatePicker" class="form-input" value="<?php echo $today_date_str; ?>" style="border: none; background: transparent; padding: 2px 4px; font-size: 13px; font-weight: 600; color: var(--text-color); outline: none;" />
                                        </div>
                                        <button type="button" class="btn btn-primary btn-sm daily-refresh-btn" id="btnRefreshAffiliateDaily" title="Làm mới dữ liệu" style="height: 34px; padding: 0 12px;">
                                            <i class="fa-solid fa-rotate"></i>
                                        </button>
                                    </div>
                                    <div class="btn-group daily-quick-dates-bar" style="display: flex; gap: 4px;">
                                        <button type="button" class="btn btn-outline btn-sm btn-aff-quick-date active" data-date="today">Hôm nay</button>
                                        <button type="button" class="btn btn-outline btn-sm btn-aff-quick-date" data-date="yesterday">Hôm qua</button>
                                        <button type="button" class="btn btn-outline btn-sm btn-aff-quick-date" data-date="day_before">Hôm kia</button>
                                        <button type="button" class="btn btn-outline btn-sm btn-aff-quick-date" data-date="7_days">7 ngày qua</button>
                                        <button type="button" class="btn btn-outline btn-sm btn-aff-quick-date" data-date="30_days">30 ngày qua</button>
                                        <button type="button" class="btn btn-outline btn-sm btn-aff-quick-date" data-date="all">Tất cả</button>
                                    </div>
                                </div>
                            </div>

                            <!-- Nhãn ngày đang xem -->
                            <div class="daily-date-status-row" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px;">
                                <div class="daily-date-status-label" style="font-size: 13.5px; font-weight: 700; color: var(--text-color);">
                                    <i class="fa-solid fa-calendar-check" style="color: var(--primary-green);"></i> Ngày Đang Xem: <span id="affDailySelectedDateLabel" style="color: var(--primary-green); font-weight: 800;">Hôm nay (<?php echo date('d/m/Y'); ?>)</span>
                                </div>
                                <span class="badge daily-date-status-badge" style="background: #f1f5f9; color: var(--text-muted); font-size: 11px;">Thiết bị & IP được ghi nhận tự động</span>
                            </div>

                            <!-- 4 THẺ KPI: TỔNG CLICK + CHI TIẾT CẢ 3 LINK -->
                            <div class="adm-stat-cards-grid aff-daily-kpi-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 14px; margin-bottom: 20px;">
                                <!-- 1. TỔNG SỐ LƯỢT NHẤP CÁC LINK -->
                                <div class="aff-daily-kpi-card" style="background: linear-gradient(135deg, #f0fdf4, #dcfce7); border: 1.5px solid #86efac; border-radius: var(--radius-md); padding: 16px; text-align: center; box-shadow: var(--shadow-sm);">
                                    <div class="daily-kpi-title" style="display: flex; align-items: center; justify-content: center; gap: 6px; color: #166534; font-size: 12px; font-weight: 700; margin-bottom: 6px;">
                                        <i class="fa-solid fa-arrow-pointer"></i> Tổng Lượt Click
                                    </div>
                                    <div class="daily-kpi-number" style="font-size: 28px; font-weight: 800; color: #15803d;" id="statAffDailyTotal"><?php echo number_format($today_total_clicks); ?></div>
                                    <span class="daily-kpi-sub" style="font-size: 11.5px; color: #166534; font-weight: 600;">Tổng cộng cả 3 link</span>
                                </div>

                                <!-- 2. LINK SHOPEE 1 (MẶC ĐỊNH) -->
                                <div class="aff-daily-kpi-card" style="background: #FFF3E0; border: 1.5px solid #FFE082; border-radius: var(--radius-md); padding: 16px; text-align: center; box-shadow: var(--shadow-sm);">
                                    <div class="daily-kpi-title" style="display: flex; align-items: center; justify-content: center; gap: 6px; color: #D84315; font-size: 12px; font-weight: 700; margin-bottom: 6px;">
                                        <i class="fa-solid fa-bag-shopping" style="color: #EE4D2D;"></i> Shopee 1 (Chính)
                                    </div>
                                    <div class="daily-kpi-number" style="font-size: 26px; font-weight: 800; color: #D84315;" id="statAffDailyShopee1"><?php echo number_format($today_shopee_1_clicks); ?></div>
                                    <div class="daily-kpi-sub" style="font-size: 11.5px; color: #E65100; font-weight: 600; margin-top: 3px;">
                                        <span id="statAffDailyShopee1Pct"><?php echo $today_total_clicks > 0 ? round(($today_shopee_1_clicks / $today_total_clicks) * 100, 1) : 0; ?>%</span> tổng lượt click
                                    </div>
                                </div>

                                <!-- 3. LINK SHOPEE 2 (LUÂN PHIÊN / XEN KẼ) -->
                                <div class="aff-daily-kpi-card" style="background: #FFF8E1; border: 1.5px solid #FFECB3; border-radius: var(--radius-md); padding: 16px; text-align: center; box-shadow: var(--shadow-sm);">
                                    <div class="daily-kpi-title" style="display: flex; align-items: center; justify-content: center; gap: 6px; color: #E65100; font-size: 12px; font-weight: 700; margin-bottom: 6px;">
                                        <i class="fa-solid fa-bag-shopping" style="color: #FF7043;"></i> Shopee 2 (Luân phiên)
                                    </div>
                                    <div class="daily-kpi-number" style="font-size: 26px; font-weight: 800; color: #E65100;" id="statAffDailyShopee2"><?php echo number_format($today_shopee_2_clicks); ?></div>
                                    <div class="daily-kpi-sub" style="font-size: 11.5px; color: #EF6C00; font-weight: 600; margin-top: 3px;">
                                        <span id="statAffDailyShopee2Pct"><?php echo $today_total_clicks > 0 ? round(($today_shopee_2_clicks / $today_total_clicks) * 100, 1) : 0; ?>%</span> tổng lượt click
                                    </div>
                                </div>

                                <!-- 4. LINK TIKTOK SHOP -->
                                <div class="aff-daily-kpi-card" style="background: #EDE7F6; border: 1.5px solid #D1C4E9; border-radius: var(--radius-md); padding: 16px; text-align: center; box-shadow: var(--shadow-sm);">
                                    <div class="daily-kpi-title" style="display: flex; align-items: center; justify-content: center; gap: 6px; color: #4A148C; font-size: 12px; font-weight: 700; margin-bottom: 6px;">
                                        <i class="fa-brands fa-tiktok" style="color: #212121;"></i> TikTok Shop
                                    </div>
                                    <div class="daily-kpi-number" style="font-size: 26px; font-weight: 800; color: #4A148C;" id="statAffDailyTikTok"><?php echo number_format($today_tiktok_clicks); ?></div>
                                    <div class="daily-kpi-sub" style="font-size: 11.5px; color: #4A148C; font-weight: 600; margin-top: 3px;">
                                        <span id="statAffDailyTikTokPct"><?php echo $today_total_clicks > 0 ? round(($today_tiktok_clicks / $today_total_clicks) * 100, 1) : 0; ?>%</span> tổng lượt click
                                    </div>
                                </div>
                            </div>

                            <!-- BẢNG LỊCH SỬ THỐNG KÊ CÁC NGÀY TRƯỚC ĐÓ (CHI TIẾT CẢ 3 LINK) -->
                            <div style="margin-top: 18px;">
                                <div class="aff-daily-history-header" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-wrap: wrap; gap: 6px;">
                                    <h4 style="font-size: 14px; font-weight: 700; color: var(--text-color); margin: 0; display: flex; align-items: center; gap: 8px;">
                                        <i class="fa-solid fa-clock-rotate-left" style="color: #6366f1;"></i> Lịch Sử Lượt Click Các Ngày Trước Đó
                                    </h4>
                                    <span style="font-size: 11.5px; color: var(--text-muted);">Bấm "Xem ngày này" để lọc nhanh</span>
                                </div>

                                <div class="table-responsive db-table-container">
                                    <table class="data-table db-data-table" style="font-size: 13px;">
                                        <thead>
                                            <tr>
                                                <th style="min-width: 120px;">Ngày</th>
                                                <th style="width: 100px;">Thứ</th>
                                                <th style="width: 120px; text-align: center; color: #15803d; font-weight: 700;">Tổng Click</th>
                                                <th style="width: 130px; text-align: center; color: #D84315;">Link Shopee 1</th>
                                                <th style="width: 130px; text-align: center; color: #E65100;">Link Shopee 2</th>
                                                <th style="width: 130px; text-align: center; color: #4A148C;">Link TikTok</th>
                                                <th style="width: 110px; text-align: center;">Độc Giả (IP)</th>
                                                <th style="width: 120px; text-align: center;">Click Gần Nhất</th>
                                                <th style="width: 120px; text-align: center;">Hành Động</th>
                                            </tr>
                                        </thead>
                                        <tbody id="affiliateDailyHistoryBody">
                                            <!-- Rendered by AJAX -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- TỔNG TÍCH LŨY TOÀN THỜI GIAN (GIỮ NGUYÊN ĐỂ ĐỐI CHIẾU) -->
                            <div class="aff-alltime-strip" style="margin-top: 20px; padding-top: 16px; border-top: 1px dashed var(--border-color); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                                <div style="font-size: 12.5px; color: var(--text-muted);">
                                    <i class="fa-solid fa-database"></i> <strong>Tích lũy toàn thời gian:</strong> 
                                    Shopee: <strong style="color: #D84315;"><?php echo number_format($shopee_clicks); ?></strong> | 
                                    TikTok: <strong style="color: #4A148C;"><?php echo number_format($tiktok_clicks); ?></strong> | 
                                    Tổng: <strong style="color: var(--primary-green);"><?php echo number_format($shopee_clicks + $tiktok_clicks); ?></strong>
                                </div>
                                <p style="font-size: 11.5px; color: var(--text-muted); margin: 0;">
                                    <i class="fa-solid fa-circle-info"></i> Hệ thống tự động ghi nhận lượt click, thiết bị và chương truyện khi độc giả tương tác mở khóa.
                                </p>
                            </div>
                        </div>

                    </div>

                    <!-- Tra Cứu & Thống Kê Chi Tiết Lượt Click Theo Bộ Truyện & Chương (Mới) -->
                    <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                            <div>
                                <h3 style="font-size: 15px; font-weight: 700; color: var(--text-color); margin: 0;">
                                    <i class="fa-solid fa-magnifying-glass-chart" style="color: #ea580c;"></i> Tra Cứu Lượt Click Theo Bộ Truyện & Từng Chương
                                </h3>
                                <p style="font-size: 12.5px; color: var(--text-muted); margin: 3px 0 0;">
                                    Tìm kiếm truyện để xem tổng click, chi tiết từng chương và số lượt click hôm nay, hôm qua, hôm kia.
                                </p>
                            </div>
                        </div>

                        <!-- Ô Tìm kiếm truyện -->
                        <div style="position: relative; max-width: 520px; margin-bottom: 18px;">
                            <div style="display: flex; gap: 8px;">
                                <div style="position: relative; flex: 1;">
                                    <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 13px;"></i>
                                    <input type="text" id="inputAffiliateStorySearch" class="form-input" placeholder="Gõ tên truyện cần tra cứu click..." style="padding-left: 34px; height: 38px; font-size: 13.5px;" autocomplete="off" />
                                </div>
                                <button type="button" class="btn btn-primary" id="btnAffiliateSearchStory" style="padding: 0 16px; height: 38px;">
                                    Tìm Kiếm
                                </button>
                            </div>
                            <!-- Dropdown kết quả gợi ý truyện -->
                            <div id="affiliateStoryDropdown" style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 100; background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); box-shadow: var(--shadow-md); max-height: 280px; overflow-y: auto; margin-top: 4px;"></div>
                        </div>

                        <!-- Kết quả thống kê của truyện đã chọn -->
                        <div id="affiliateStoryStatsResult" style="display: none;">
                            <!-- Header thông tin truyện -->
                            <div style="background: #fff7ed; border: 1px solid #fed7aa; border-radius: var(--radius-md); padding: 14px 18px; margin-bottom: 16px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 38px; height: 38px; border-radius: 8px; background: #ffedd5; color: #ea580c; display: flex; align-items: center; justify-content: center; font-size: 18px;">
                                        <i class="fa-solid fa-book-bookmark"></i>
                                    </div>
                                    <div>
                                        <h4 id="affiliateSelectedStoryTitle" style="margin: 0; font-size: 15.5px; font-weight: 700; color: #9a3412;">--</h4>
                                        <span style="font-size: 12px; color: #c2410c;">Thống kê lượt click Shopee & TikTok Shop</span>
                                    </div>
                                </div>
                                <div id="affiliateSelectedStoryActions"></div>
                            </div>

                            <!-- 4 Thẻ KPI của truyện này -->
                            <div class="adm-stat-cards-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; margin-bottom: 20px;">
                                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 12px 16px;">
                                    <div style="font-size: 11.5px; color: var(--text-muted); font-weight: 600;">Tổng Click Truyện Này</div>
                                    <div style="font-size: 22px; font-weight: 800; color: #ea580c; margin-top: 4px;" id="statAffStoryTotal">0</div>
                                    <div style="font-size: 11px; color: var(--text-muted);" id="statAffStorySubTotal">Shopee: 0 | TikTok: 0</div>
                                </div>

                                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 12px 16px;">
                                    <div style="font-size: 11.5px; color: #16a34a; font-weight: 600;"><i class="fa-solid fa-calendar-day"></i> Click Hôm Nay</div>
                                    <div style="font-size: 22px; font-weight: 800; color: #16a34a; margin-top: 4px;" id="statAffStoryToday">0</div>
                                    <div style="font-size: 11px; color: var(--text-muted);" id="statAffStoryTodayDate">--</div>
                                </div>

                                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 12px 16px;">
                                    <div style="font-size: 11.5px; color: #0284c7; font-weight: 600;"><i class="fa-solid fa-calendar-minus"></i> Click Hôm Qua</div>
                                    <div style="font-size: 22px; font-weight: 800; color: #0284c7; margin-top: 4px;" id="statAffStoryYesterday">0</div>
                                    <div style="font-size: 11px; color: var(--text-muted);" id="statAffStoryYesterdayDate">--</div>
                                </div>

                                <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 12px 16px;">
                                    <div style="font-size: 11.5px; color: #7c3aed; font-weight: 600;"><i class="fa-solid fa-clock-rotate-left"></i> Click Hôm Kia</div>
                                    <div style="font-size: 22px; font-weight: 800; color: #7c3aed; margin-top: 4px;" id="statAffStoryDayBefore">0</div>
                                    <div style="font-size: 11px; color: var(--text-muted);" id="statAffStoryDayBeforeDate">--</div>
                                </div>
                            </div>

                            <!-- Bảng chi tiết click từng chương của truyện -->
                            <h4 style="font-size: 14px; font-weight: 700; color: var(--text-color); margin-bottom: 10px;">
                                <i class="fa-solid fa-list-ol"></i> Chi Tiết Lượt Click Từng Chương Của Truyện
                            </h4>
                            <div class="table-responsive db-table-container">
                                <table class="data-table db-data-table" style="width: 100%; font-size: 13px;">
                                    <thead>
                                        <tr>
                                            <th style="width: 110px; text-align: center;">Chương</th>
                                            <th style="width: 110px; text-align: center;">Tổng Lượt Click</th>
                                            <th style="width: 110px; text-align: center;">Click Shopee</th>
                                            <th style="width: 110px; text-align: center;">Click TikTok</th>
                                            <th style="width: 110px; text-align: center; color: #16a34a;">Hôm Nay</th>
                                            <th style="width: 110px; text-align: center; color: #0284c7;">Hôm Qua</th>
                                            <th style="width: 110px; text-align: center; color: #7c3aed;">Hôm Kia</th>
                                            <th style="min-width: 130px; text-align: center;">Click Gần Nhất</th>
                                        </tr>
                                    </thead>
                                    <tbody id="affiliateStoryChaptersBody">
                                        <!-- Rendered by JS -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Bảng Nhật ký Clicks Gần Nhất (Không hiển thị IP theo yêu cầu) -->
                    <h3 style="font-size: 15px; font-weight: 700; color: var(--primary-green); margin-bottom: 12px;">
                        <i class="fa-solid fa-list-check"></i> Nhật Ký Lượt Click Gần Đây Nhất
                    </h3>
                    <div class="table-responsive db-table-container">
                        <table class="data-table db-data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nền Tảng</th>
                                    <th>Chương Mở Khóa</th>
                                    <th>Thời Gian</th>
                                    <th>Liên Kết</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recent_clicks)) : ?>
                                    <?php foreach ($recent_clicks as $clk) : ?>
                                        <tr>
                                            <td>#<?php echo $clk->id; ?></td>
                                            <td>
                                                <?php if ($clk->link_type === 'shopee') : ?>
                                                    <span class="badge" style="background:#FFF3E0; color:#D84315;"><i class="fa-solid fa-bag-shopping"></i> Shopee</span>
                                                <?php else : ?>
                                                    <span class="badge" style="background:#EDE7F6; color:#4A148C;"><i class="fa-brands fa-tiktok"></i> TikTok</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>Chương <?php echo $clk->chapter_num ?: 'Chung'; ?></td>
                                            <td style="font-size: 12px; color: var(--text-muted);"><?php echo date('d/m/Y H:i:s', strtotime($clk->created_at)); ?></td>
                                            <td style="max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; font-size: 12px;">
                                                <a href="<?php echo esc_url($clk->url); ?>" target="_blank" style="color: var(--primary-green);"><?php echo esc_html($clk->url); ?></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 20px;">Chưa có lượt click nào được ghi nhận.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- =================================================================
                     TAB 4: TIỀN LƯƠNG DỊCH GIẢ (8Đ / VIEW)
                     ================================================================= -->
                <section id="admTabSalaries" class="dash-tab-pane">
                    <?php $rate = (int) get_option('muop_salary_rate', 8); ?>
                    <div style="background: linear-gradient(135deg, #FFF0F5, #FCE4EC); padding: 16px 20px; border-radius: var(--radius-md); margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                        <div>
                            <h3 style="font-size: 16px; font-weight: 800; color: var(--primary-green); margin: 0;">
                                <i class="fa-solid fa-calculator"></i> Bảng Kê Quyết Toán Nhuận Bút Dịch Giả
                            </h3>
                            <p style="font-size: 12.5px; color: var(--text-muted); margin-top: 3px; margin-bottom: 0;">
                                Định mức tính thưởng: <strong><?php echo $rate; ?>đ</strong> / 1 lượt xem (view) • Chu kỳ quyết toán: Hàng tháng
                            </p>
                        </div>
                        <div style="font-size: 13.5px; font-weight: 700; color: var(--primary-green); background: #fff; padding: 6px 16px; border-radius: var(--radius-full); box-shadow: var(--shadow-sm);">
                            Kỳ hiện tại: Tháng <?php echo date('m/Y'); ?>
                        </div>
                    </div>

                    <div class="table-responsive db-table-container">
                        <table class="data-table db-data-table">
                            <thead>
                                <tr>
                                    <th>Dịch Giả</th>
                                    <th>Email</th>
                                    <th>Số Truyện</th>
                                    <th>Lượt Xem Tháng</th>
                                    <th>Nhuận Bút Dự Kiến</th>
                                    <th>Thông Tin Ngân Hàng</th>
                                    <th>Trạng Thái</th>
                                    <th style="width: 170px; text-align: center;">Hành Động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($translators as $tr) : 
                                    $tr_stories = get_posts(array('post_type' => 'truyen', 'posts_per_page' => -1, 'author' => $tr->ID));
                                    $tr_count = count($tr_stories);
                                    
                                    $tr_views_month = 0;
                                    foreach ($tr_stories as $ts) {
                                        $vm = (int) get_post_meta($ts->ID, '_truyen_views_' . $current_month_str, true);
                                        $v_all = (int) get_post_meta($ts->ID, '_truyen_views', true);
                                        $tr_views_month += ($vm ?: $v_all);
                                    }

                                    $sal_cur = $tr_views_month * $rate;

                                    $tr_bank_name   = get_user_meta($tr->ID, '_muop_bank_name', true);
                                    $tr_bank_holder = get_user_meta($tr->ID, '_muop_bank_account_holder', true);
                                    $tr_bank_num    = get_user_meta($tr->ID, '_muop_bank_account_number', true);
                                    $tr_bank_str    = $tr_bank_num ? ($tr_bank_name . ' - ' . $tr_bank_num . ' (' . $tr_bank_holder . ')') : '';
                                ?>
                                    <tr>
                                        <td><strong><?php echo esc_html($tr->display_name); ?></strong></td>
                                        <td><?php echo esc_html($tr->user_email); ?></td>
                                        <td><strong><?php echo $tr_count; ?></strong> bộ</td>
                                        <td><i class="fa-solid fa-eye"></i> <?php echo number_format($tr_views_month); ?></td>
                                        <td style="font-size: 14.5px; font-weight: 800; color: #2E7D32;">
                                            <?php echo number_format($sal_cur); ?> VNĐ
                                        </td>
                                        <td style="font-size: 12px;">
                                            <?php if (!empty($tr_bank_num)) : ?>
                                                <strong><?php echo esc_html($tr_bank_name); ?></strong><br>
                                                <span style="font-family: monospace; font-size: 12px;"><?php echo esc_html($tr_bank_num); ?></span><br>
                                                <span style="color: var(--text-muted);"><?php echo esc_html($tr_bank_holder); ?></span>
                                            <?php else : ?>
                                                <span style="color: #ea580c; font-size: 11.5px;"><i class="fa-solid fa-triangle-exclamation"></i> Chưa cập nhật</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge badge-full"><i class="fa-solid fa-check"></i> Sẵn sàng thanh toán</span>
                                        </td>
                                        <td style="text-align: center;">
                                            <button type="button" class="btn btn-primary btn-xs btn-open-pay-modal" 
                                                    data-translator-id="<?php echo $tr->ID; ?>" 
                                                    data-translator-name="<?php echo esc_attr($tr->display_name); ?>" 
                                                    data-amount="<?php echo $sal_cur; ?>" 
                                                    data-views="<?php echo $tr_views_month; ?>" 
                                                    data-period="<?php echo date('m/Y'); ?>" 
                                                    data-bank="<?php echo esc_attr($tr_bank_str); ?>">
                                                <i class="fa-solid fa-receipt"></i> Thanh Toán & Bill
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Lịch sử quyết toán -->
                    <div style="margin-top: 28px;">
                        <h4 style="font-size: 14.5px; font-weight: 700; color: var(--primary-green); margin-bottom: 12px;">
                            <i class="fa-solid fa-clock-rotate-left"></i> Lịch Sử Quyết Toán & Bill Đã Thanh Toán Gần Đây
                        </h4>
                        <?php
                        $table_payments = $wpdb->prefix . 'muop_translator_payments';
                        $recent_payments = $wpdb->get_results("SELECT * FROM $table_payments ORDER BY id DESC LIMIT 20");
                        ?>
                        <div class="table-responsive db-table-container">
                            <table class="data-table db-data-table" style="font-size: 12.5px;">
                                <thead>
                                    <tr>
                                        <th>Kỳ</th>
                                        <th>Dịch Giả</th>
                                        <th>Lượt Xem</th>
                                        <th>Số Tiền</th>
                                        <th>Ngân Hàng</th>
                                        <th>Thời Gian</th>
                                        <th>Bill Chuyển Khoản</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recent_payments)) : ?>
                                        <?php foreach ($recent_payments as $rp) : 
                                            $rp_tr = get_userdata($rp->translator_id);
                                        ?>
                                            <tr>
                                                <td><strong>Tháng <?php echo esc_html($rp->period); ?></strong></td>
                                                <td><strong><?php echo esc_html($rp_tr ? $rp_tr->display_name : 'ID #' . $rp->translator_id); ?></strong></td>
                                                <td><i class="fa-solid fa-eye"></i> <?php echo number_format($rp->views); ?></td>
                                                <td style="color: #2E7D32; font-weight: 800;"><?php echo number_format($rp->amount); ?> VNĐ</td>
                                                <td style="font-size: 12px;"><?php echo esc_html($rp->bank_name . ' - ' . $rp->bank_account_number); ?></td>
                                                <td style="font-size: 12px; color: var(--text-muted);"><?php echo date('d/m/Y H:i', strtotime($rp->created_at)); ?></td>
                                                <td>
                                                    <?php if (!empty($rp->bill_image)) : ?>
                                                        <button type="button" class="btn btn-secondary btn-xs btn-view-bill" data-bill-url="<?php echo esc_url($rp->bill_image); ?>">
                                                            <i class="fa-solid fa-receipt"></i> Xem Bill
                                                        </button>
                                                    <?php else : ?>
                                                        <span style="color: var(--text-muted); font-size: 11px;">Không có</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <tr>
                                            <td colspan="7" style="text-align: center; padding: 20px; color: var(--text-muted);">Chưa có lịch sử thanh toán nào được ghi nhận.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <!-- =================================================================
                     TAB 5: QUẢN LÝ THỂ LOẠI
                     ================================================================= -->
                <section id="admTabGenres" class="dash-tab-pane">
                    <!-- Hộp Thêm Thể Loại Mới Cho Admin -->
                    <div id="admBoxAddGenre" style="display: none; margin-bottom: 20px; padding: 16px; background: var(--bg-card); border: 1.5px solid var(--primary-green); border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
                        <div style="font-weight: 700; font-size: 13.5px; color: var(--primary-green); margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-folder-plus"></i> Thêm Thể Loại Mới Vào Hệ Thống
                        </div>
                        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                            <input type="text" id="admInputNewGenre" class="form-input" placeholder="Nhập tên thể loại mới (vd: Trinh thám, Kinh dị, Xuyên không...)" style="flex: 1; min-width: 240px; height: 38px; font-size: 13.5px;" />
                            <button type="button" id="admBtnConfirmAddGenre" class="btn btn-primary" style="height: 38px; padding: 0 18px; font-size: 13px; white-space: nowrap;">
                                <i class="fa-solid fa-check"></i> Lưu Thể Loại
                            </button>
                            <button type="button" id="admBtnCancelAddGenre" class="btn btn-secondary" style="height: 38px; padding: 0 14px; font-size: 13px;">
                                Hủy
                            </button>
                        </div>
                        <div id="admAddGenreStatus" style="font-size: 12.5px; margin-top: 8px; display: none;"></div>
                    </div>

                    <!-- Danh Sách Thẻ Thể Loại (ẢNH 1: Dấu 3 chấm dọc - Sửa, Xóa, Chi tiết) -->
                    <div id="admGenresGrid" class="adm-genres-grid">
                        <?php if (!empty($all_genres) && !is_wp_error($all_genres)) : ?>
                            <?php foreach ($all_genres as $g) : ?>
                                <div class="adm-genre-card" data-id="<?php echo esc_attr($g->term_id); ?>" data-name="<?php echo esc_attr(mb_strtolower($g->name, 'UTF-8')); ?>" style="background: var(--bg-card); padding: 14px 16px; border-radius: var(--radius-md); border: 1px solid var(--border-color); display: flex; flex-direction: column; justify-content: space-between; gap: 10px; box-shadow: var(--shadow-sm); position: relative;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                        <span class="adm-genre-title" style="font-weight: 700; color: var(--text-main); font-size: 14.5px; word-break: break-word;"><?php echo esc_html($g->name); ?></span>
                                        <span class="badge badge-green" style="font-size: 11px; white-space: nowrap;"><?php echo (int)$g->count; ?> truyện</span>
                                    </div>
                                    <div style="display: flex; align-items: center; justify-content: flex-end; padding-top: 8px; border-top: 1px dashed var(--border-light);">
                                        <div class="story-actions-dropdown genre-actions-dropdown">
                                            <button type="button" class="btn-story-dropdown-trigger btn-genre-dropdown-trigger" title="Tác vụ thể loại" data-id="<?php echo esc_attr($g->term_id); ?>" data-name="<?php echo esc_attr($g->name); ?>" data-count="<?php echo (int)$g->count; ?>">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>
                                            <div class="story-dropdown-menu">
                                                <button type="button" class="story-dropdown-item adm-btn-edit-genre" data-id="<?php echo esc_attr($g->term_id); ?>" data-name="<?php echo esc_attr($g->name); ?>">
                                                    <i class="fa-solid fa-pen-to-square" style="color: #0284c7;"></i> Sửa
                                                </button>
                                                <button type="button" class="story-dropdown-item adm-btn-delete-genre" data-id="<?php echo esc_attr($g->term_id); ?>" data-name="<?php echo esc_attr($g->name); ?>" style="color: #ef4444;">
                                                    <i class="fa-solid fa-trash-can"></i> Xóa
                                                </button>
                                                <button type="button" class="story-dropdown-item adm-btn-detail-genre" data-id="<?php echo esc_attr($g->term_id); ?>" data-name="<?php echo esc_attr($g->name); ?>" data-count="<?php echo (int)$g->count; ?>">
                                                    <i class="fa-solid fa-circle-info" style="color: var(--primary-green);"></i> Chi tiết
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Thông báo khi không tìm thấy kết quả -->
                    <div id="admNoGenreFound" style="display: none; padding: 24px; text-align: center; color: var(--text-muted); font-size: 14px; background: var(--bg-card); border-radius: var(--radius-md); border: 1px dashed var(--border-color); margin-top: 10px;">
                        <i class="fa-solid fa-circle-question" style="font-size: 20px; margin-bottom: 6px; display: block;"></i>
                        Không tìm thấy thể loại nào phù hợp với từ khóa!
                    </div>

                    <!-- Modal Sửa Tên Thể Loại -->
                    <div id="admModalEditGenre" class="adm-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 99999; align-items: center; justify-content: center; padding: 16px;">
                        <div style="background: var(--bg-card); width: 100%; max-width: 420px; border-radius: var(--radius-md); box-shadow: var(--shadow-lg); border: 1px solid var(--border-color); overflow: hidden;">
                            <div style="padding: 14px 18px; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; justify-content: space-between; background: var(--pastel-green);">
                                <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--primary-green); display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa Tên Thể Loại
                                </h4>
                                <button type="button" id="admBtnCloseEditModal" style="background: none; border: none; font-size: 16px; color: var(--text-muted); cursor: pointer;" title="Đóng">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            <div style="padding: 18px;">
                                <input type="hidden" id="admEditGenreId" value="" />
                                <div class="form-group" style="margin-bottom: 14px;">
                                    <label class="form-label" for="admEditGenreName" style="font-size: 13px; font-weight: 600; margin-bottom: 6px;">Tên thể loại:</label>
                                    <input type="text" id="admEditGenreName" class="form-input" style="width: 100%; height: 38px; font-size: 13.5px;" />
                                </div>
                                <div id="admEditGenreStatus" style="font-size: 12.5px; margin-bottom: 12px; display: none;"></div>
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    <button type="button" id="admBtnCancelEditModal" class="btn btn-secondary" style="padding: 7px 14px; font-size: 13px;">Hủy bỏ</button>
                                    <button type="button" id="admBtnSaveEditGenre" class="btn btn-primary" style="padding: 7px 18px; font-size: 13px;">
                                        <i class="fa-solid fa-check"></i> Lưu Thay Đổi
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =================================================================
                     TAB 5.1: QUẢN LÝ TỪ NHẠY CẢM & KIỂM DUYỆT (THIẾT KẾ GIỐNG HÌNH 2)
                     ================================================================= -->
                <section id="admTabSensitiveWords" class="dash-tab-pane">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 16px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <h3 style="font-size: 17px; font-weight: 750; color: var(--primary-green); margin: 0; display: inline-flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-shield-halved"></i> Danh Sách Từ Ngữ Nhạy Cảm & Kiểm Duyệt
                            </h3>
                            <span class="badge badge-hot" id="admSensitiveWordsTotalBadge" style="font-size: 12px; font-weight: 700; padding: 3px 10px; border-radius: 20px;">
                                <?php echo count($all_sensitive_words); ?> từ
                            </span>
                        </div>
                        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                            <div style="position: relative; width: 220px;">
                                <input type="text" id="admSearchSensitiveWord" class="form-input" placeholder="Tìm kiếm từ nhạy cảm..." style="height: 36px; font-size: 13px; padding-left: 32px; width: 100%; border-radius: 6px;" />
                                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); font-size: 13px; color: var(--text-muted); pointer-events: none;"></i>
                            </div>
                            <button type="button" id="admBtnToggleAddWord" class="btn btn-primary" style="height: 36px; padding: 0 16px; font-size: 13px; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-plus"></i> Thêm Từ Mới
                            </button>
                        </div>
                    </div>

                    <!-- Hộp Thêm Từ Mới Cho Admin -->
                    <div id="admBoxAddWord" style="display: none; margin-bottom: 20px; padding: 16px; background: var(--bg-card); border: 1.5px solid var(--primary-green); border-radius: var(--radius-md); box-shadow: var(--shadow-sm);">
                        <div style="font-weight: 700; font-size: 13.5px; color: var(--primary-green); margin-bottom: 10px; display: flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-shield-plus"></i> Thêm Từ Ngữ Nhạy Cảm Mới Vào Hệ Thống
                        </div>
                        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                            <input type="text" id="admInputNewWord" class="form-input" placeholder="Nhập từ hoặc cụm từ nhạy cảm mới (vd: chửi thề, 18+, bạo lực...)" style="flex: 1; min-width: 240px; height: 38px; font-size: 13.5px;" />
                            <button type="button" id="admBtnConfirmAddWord" class="btn btn-primary" style="height: 38px; padding: 0 18px; font-size: 13px; white-space: nowrap;">
                                <i class="fa-solid fa-check"></i> Lưu Từ Mới
                            </button>
                            <button type="button" id="admBtnCancelAddWord" class="btn btn-secondary" style="height: 38px; padding: 0 14px; font-size: 13px;">
                                Hủy
                            </button>
                        </div>
                        <div id="admAddWordStatus" style="font-size: 12.5px; margin-top: 8px; display: none;"></div>
                    </div>

                    <!-- Danh Sách Thẻ Từ Nhạy Cảm - THIẾT KẾ GIỐNG HỆT HÌNH 2 -->
                    <div id="admSensitiveWordsGrid" class="adm-genres-grid">
                        <?php if (!empty($all_sensitive_words)) : ?>
                            <?php foreach ($all_sensitive_words as $w) : ?>
                                <div class="adm-genre-card adm-word-card" data-word="<?php echo esc_attr(mb_strtolower($w, 'UTF-8')); ?>" style="background: var(--bg-card); padding: 14px 16px; border-radius: var(--radius-md); border: 1px solid var(--border-color); display: flex; flex-direction: column; justify-content: space-between; gap: 10px; box-shadow: var(--shadow-sm); position: relative;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                        <span class="adm-genre-title adm-word-title" style="font-weight: 700; color: var(--text-main); font-size: 14.5px; word-break: break-word;"><?php echo esc_html($w); ?></span>
                                        <span class="badge badge-hot" style="font-size: 11px; white-space: nowrap; background: #fee2e2; color: #dc2626; border: 1px solid #f87171;">Từ cấm</span>
                                    </div>
                                    <div style="display: flex; align-items: center; justify-content: flex-end; padding-top: 8px; border-top: 1px dashed var(--border-light);">
                                        <div class="story-actions-dropdown genre-actions-dropdown">
                                            <button type="button" class="btn-story-dropdown-trigger btn-genre-dropdown-trigger" title="Tác vụ từ nhạy cảm" data-word="<?php echo esc_attr($w); ?>">
                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                            </button>
                                            <div class="story-dropdown-menu">
                                                <button type="button" class="story-dropdown-item adm-btn-edit-word" data-word="<?php echo esc_attr($w); ?>">
                                                    <i class="fa-solid fa-pen-to-square" style="color: #0284c7;"></i> Sửa
                                                </button>
                                                <button type="button" class="story-dropdown-item adm-btn-delete-word" data-word="<?php echo esc_attr($w); ?>" style="color: #ef4444;">
                                                    <i class="fa-solid fa-trash-can"></i> Xóa
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <!-- Thông báo khi không tìm thấy kết quả -->
                    <div id="admNoWordFound" style="display: none; padding: 24px; text-align: center; color: var(--text-muted); font-size: 14px; background: var(--bg-card); border-radius: var(--radius-md); border: 1px dashed var(--border-color); margin-top: 10px;">
                        <i class="fa-solid fa-circle-question" style="font-size: 20px; margin-bottom: 6px; display: block;"></i>
                        Không tìm thấy từ nhạy cảm nào phù hợp với từ khóa!
                    </div>

                    <!-- Modal Sửa Từ Nhạy Cảm -->
                    <div id="admModalEditWord" class="adm-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 99999; align-items: center; justify-content: center; padding: 16px;">
                        <div style="background: var(--bg-card); width: 100%; max-width: 420px; border-radius: var(--radius-md); box-shadow: var(--shadow-lg); border: 1px solid var(--border-color); overflow: hidden;">
                            <div style="padding: 14px 18px; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; justify-content: space-between; background: var(--pastel-green);">
                                <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--primary-green); display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa Từ Nhạy Cảm
                                </h4>
                                <button type="button" id="admBtnCloseEditWordModal" style="background: none; border: none; font-size: 16px; color: var(--text-muted); cursor: pointer;" title="Đóng">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            <div style="padding: 18px;">
                                <input type="hidden" id="admEditOldWord" value="" />
                                <div class="form-group" style="margin-bottom: 14px;">
                                    <label class="form-label" for="admEditWordInput" style="font-size: 13px; font-weight: 600; margin-bottom: 6px;">Từ nhạy cảm:</label>
                                    <input type="text" id="admEditWordInput" class="form-input" style="width: 100%; height: 38px; font-size: 13.5px;" />
                                </div>
                                <div id="admEditWordStatus" style="font-size: 12.5px; margin-bottom: 12px; display: none;"></div>
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    <button type="button" id="admBtnCancelEditWordModal" class="btn btn-secondary" style="padding: 7px 14px; font-size: 13px;">Hủy bỏ</button>
                                    <button type="button" id="admBtnSaveEditWord" class="btn btn-primary" style="padding: 7px 18px; font-size: 13px;">
                                        <i class="fa-solid fa-check"></i> Lưu Thay Đổi
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- =================================================================
                     TAB 6: BÌNH LUẬN & ĐÁNH GIÁ
                     ================================================================= -->
                <section id="admTabComments" class="dash-tab-pane">
                    <h3 style="font-size: 16px; font-weight: 700; color: var(--primary-green); margin-bottom: 16px;">
                        <i class="fa-solid fa-comments"></i> Bình Luận & Đánh Giá Mới Nhất
                    </h3>
                    <ul class="comment-list-ul">
                        <?php
                        $recent_all_comments = get_comments(array('number' => 20, 'status' => 'approve'));
                        if (!empty($recent_all_comments)) :
                            foreach ($recent_all_comments as $cmt) :
                                $cmt_p = get_post($cmt->comment_post_ID);
                                $cmt_identity = function_exists('muop_get_comment_author_identity')
                                    ? muop_get_comment_author_identity($cmt->user_id, $cmt->comment_post_ID, $cmt->comment_author)
                                    : array('display_name' => $cmt->comment_author, 'initial' => strtoupper(substr($cmt->comment_author, 0, 1)), 'is_team' => false, 'role_badge' => '');
                        ?>
                            <li class="comment-item" id="admin-comment-<?php echo $cmt->comment_ID; ?>">
                                <div class="comment-avatar">
                                    <?php echo esc_html($cmt_identity['initial']); ?>
                                </div>
                                <div class="comment-body">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                                        <div>
                                            <span class="comment-author-name"><?php echo esc_html($cmt_identity['display_name']); ?></span>
                                            <?php if (!empty($cmt_identity['is_team']) && !empty($cmt_identity['role_badge'])) : ?>
                                                <span class="comment-team-badge"><i class="fa-solid fa-feather-pointed"></i> <?php echo esc_html($cmt_identity['role_badge']); ?></span>
                                            <?php endif; ?>
                                            <span class="comment-time"><?php echo esc_html(muop_time_ago(strtotime($cmt->comment_date))); ?></span>
                                            <span style="font-size: 12px; color: var(--text-muted); margin-left: 8px;">
                                                trong bài: <strong><?php echo esc_html($cmt_p ? $cmt_p->post_title : ''); ?></strong>
                                            </span>
                                        </div>
                                        <button type="button" class="btn-delete-comment" data-comment-id="<?php echo (int) $cmt->comment_ID; ?>" title="Xóa bình luận này">
                                            <i class="fa-solid fa-trash-can"></i> Xóa
                                        </button>
                                    </div>
                                    <div class="comment-text"><?php echo muop_render_comment_content($cmt->comment_content); ?></div>
                                </div>
                            </li>
                        <?php 
                            endforeach;
                        else :
                            echo '<p style="color: var(--text-muted); padding: 20px;">Chưa có bình luận nào.</p>';
                        endif;
                        ?>
                    </ul>
                </section>

                <!-- =================================================================
                     TAB 7: BÁO LỖI CHƯƠNG & KHIẾU NẠI
                     ================================================================= -->
                <section id="admTabReports" class="dash-tab-pane">
                    <div style="margin-bottom: 16px;">
                        <h3 style="font-size: 16px; font-weight: 700; color: var(--primary-green); margin-bottom: 4px;">
                            <i class="fa-solid fa-triangle-exclamation"></i> Báo Lỗi Chương Truyện & Khiếu Nại (<?php echo count($all_reports); ?>)
                        </h3>
                        <p style="font-size: 12.5px; color: var(--text-muted); margin: 0;">
                            Danh sách lỗi do độc giả báo về. Bạn có thể phản hồi và cập nhật trạng thái xử lý trực tiếp.
                        </p>
                    </div>

                    <div class="table-responsive db-table-container">
                        <table class="data-table db-data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Người Báo Lỗi</th>
                                    <th>Truyện & Chương</th>
                                    <th>Loại Lỗi</th>
                                    <th>Nội Dung Mô Tả</th>
                                    <th>Thời Gian</th>
                                    <th>Trạng Thái</th>
                                    <th style="width: 130px; text-align: center;">Hành Động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($all_reports)) : ?>
                                    <?php foreach ($all_reports as $rep) : 
                                        $rep_story = get_post($rep->story_id);
                                        $rep_user = $rep->user_id ? get_userdata($rep->user_id) : null;
                                        $rep_user_name = $rep_user ? $rep_user->display_name : 'Độc giả ẩn danh';
                                    ?>
                                        <tr>
                                            <td>#<?php echo $rep->id; ?></td>
                                            <td><strong><?php echo esc_html($rep_user_name); ?></strong></td>
                                            <td>
                                                <a href="<?php echo esc_url(get_permalink($rep->chapter_id)); ?>" target="_blank" style="color: var(--primary-green); font-weight: 600;">
                                                    <?php echo esc_html($rep_story ? $rep_story->post_title : 'Truyện'); ?> - Chương <?php echo esc_html($rep->chapter_num); ?>
                                                </a>
                                            </td>
                                            <td><span class="badge" style="background:#FEE2E2; color:#DC2626;"><?php echo esc_html($rep->issue_type); ?></span></td>
                                            <td style="max-width: 250px; font-size: 12.5px;">
                                                <?php echo esc_html($rep->description); ?>
                                                <?php if (!empty($rep->admin_reply)) : ?>
                                                    <div style="margin-top: 4px; padding: 4px 8px; background: #E8F5E9; border-radius: 4px; color: #2E7D32; font-size: 11.5px;">
                                                        <strong>Phản hồi:</strong> <?php echo esc_html($rep->admin_reply); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td style="font-size: 12px; color: var(--text-muted);"><?php echo date('d/m/Y H:i', strtotime($rep->created_at)); ?></td>
                                            <td>
                                                <?php if ($rep->status === 'resolved') : ?>
                                                    <span class="badge badge-full"><i class="fa-solid fa-check"></i> Đã xử lý</span>
                                                <?php else : ?>
                                                    <span class="badge badge-hot"><i class="fa-solid fa-clock"></i> Chờ xử lý</span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: center;">
                                                <button type="button" class="btn btn-primary btn-xs btn-open-reply-report" 
                                                        data-report-id="<?php echo $rep->id; ?>" 
                                                        data-story="<?php echo esc_attr($rep_story ? $rep_story->post_title : ''); ?>" 
                                                        data-chapter-num="<?php echo $rep->chapter_num; ?>" 
                                                        data-reply="<?php echo esc_attr($rep->admin_reply); ?>" 
                                                        data-status="<?php echo esc_attr($rep->status); ?>">
                                                    <i class="fa-solid fa-reply"></i> Phản Hồi
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="8" style="text-align: center; padding: 25px; color: var(--text-muted);">Hiện không có báo lỗi chương nào.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- =================================================================
                     TAB 8: PHÁT THÔNG BÁO HỆ THỐNG
                     ================================================================= -->
                <section id="admTabBroadcast" class="dash-tab-pane">
                    <div style="margin-bottom: 16px;">
                        <h3 style="font-size: 16px; font-weight: 700; color: var(--primary-green); margin-bottom: 4px;">
                            <i class="fa-solid fa-bullhorn"></i> Phát Thông Báo Hệ Thống (Broadcast)
                        </h3>
                        <p style="font-size: 12.5px; color: var(--text-muted); margin: 0;">
                            Gửi thông báo tới toàn bộ người dùng, hoặc riêng nhóm dịch giả / độc giả trên hệ thống.
                        </p>
                    </div>

                    <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 22px; max-width: 650px; box-shadow: var(--shadow-sm);">
                        <form id="formAdminBroadcast">
                            <div class="form-group" style="margin-bottom: 14px;">
                                <label class="form-label" style="font-weight: 600;">Gửi Đến Đối Tượng <span style="color: #dc2626;">*</span></label>
                                <select name="target" class="form-input" style="width: 100%;">
                                    <option value="all">Tất Cả Người Dùng (Độc Giả & Dịch Giả)</option>
                                    <option value="dich_gia">Chỉ Nhóm Dịch Giả (Translators)</option>
                                    <option value="doc_gia">Chỉ Nhóm Độc Giả (Readers)</option>
                                </select>
                            </div>

                            <div class="form-group" style="margin-bottom: 14px;">
                                <label class="form-label" style="font-weight: 600;">Tiêu Đề Thông Báo <span style="color: #dc2626;">*</span></label>
                                <input type="text" name="title" class="form-input" placeholder="VD: Thông báo cập nhật hệ thống / Sự kiện mới..." required style="width: 100%;" />
                            </div>

                            <div class="form-group" style="margin-bottom: 14px;">
                                <label class="form-label" style="font-weight: 600;">Nội Dung Chi Tiết <span style="color: #dc2626;">*</span></label>
                                <textarea name="message" class="form-input" rows="4" placeholder="Nhập nội dung thông báo gửi đến người dùng..." required style="width: 100%;"></textarea>
                            </div>

                            <div class="form-group" style="margin-bottom: 18px;">
                                <label class="form-label" style="font-weight: 600;">Liên Kết Kèm Theo (Tùy chọn)</label>
                                <input type="url" name="link" class="form-input" placeholder="https://..." style="width: 100%;" />
                            </div>

                            <button type="submit" class="btn btn-primary" id="btnSubmitBroadcast" style="padding: 9px 22px; font-size: 13.5px;">
                                <i class="fa-solid fa-paper-plane"></i> Gửi Thông Báo Ngay
                            </button>
                            <div id="broadcastStatusMsg" style="margin-top: 12px; font-size: 13px; display: none;"></div>
                        </form>
                    </div>
                </section>

                <!-- =================================================================
                     TAB 8B: CÀI ĐẶT TRANG WEB (HIỆU ỨNG MÙA LỄ, NHẠC NỀN, CHỮ CHẠY)
                     ================================================================= -->
                <section id="admTabSiteSettings" class="dash-tab-pane">
                    <div class="site-settings-subtabs" id="siteSettingsSubtabs" style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 18px; padding: 6px; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 12px; width: 100%; max-width: 100%;">
                        <button type="button" class="site-settings-subtab-btn active" data-subtab="subTabSiteEffects" style="display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 9px; border: none; cursor: pointer; font-size: 13.5px; font-weight: 700; background: var(--primary-green); color: #ffffff; transition: all 0.2s;">
                            <i class="fa-solid fa-wand-magic-sparkles"></i> Hiệu ứng sự kiện
                        </button>
                        <button type="button" class="site-settings-subtab-btn" data-subtab="subTabSiteBgMusic" style="display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 9px; border: none; cursor: pointer; font-size: 13.5px; font-weight: 600; background: transparent; color: var(--text-main); transition: all 0.2s;">
                            <i class="fa-solid fa-music" style="color: #ec4899;"></i> Nhạc nền web
                        </button>
                        <button type="button" class="site-settings-subtab-btn" data-subtab="subTabSiteMarquee" style="display: inline-flex; align-items: center; gap: 7px; padding: 9px 16px; border-radius: 9px; border: none; cursor: pointer; font-size: 13.5px; font-weight: 600; background: transparent; color: var(--text-main); transition: all 0.2s;">
                            <i class="fa-solid fa-scroll" style="color: #16a34a;"></i> Chữ chạy trang chủ
                        </button>
                    </div>

                    <div id="subTabSiteEffects" class="site-settings-subpane">
                        <?php if (function_exists('muop_render_admin_site_settings_panel')) { muop_render_admin_site_settings_panel(); } ?>
                    </div>
                    <div id="subTabSiteBgMusic" class="site-settings-subpane" style="display: none;">
                        <?php if (function_exists('muop_render_admin_bg_music_panel')) { muop_render_admin_bg_music_panel(); } ?>
                    </div>
                    <div id="subTabSiteMarquee" class="site-settings-subpane" style="display: none;">
                        <?php if (function_exists('muop_render_admin_home_marquee_panel')) { muop_render_admin_home_marquee_panel(); } ?>
                    </div>

                    <script>
                    (function() {
                        var bar = document.getElementById('siteSettingsSubtabs');
                        if (!bar) return;
                        bar.addEventListener('click', function(e) {
                            var btn = e.target.closest('.site-settings-subtab-btn');
                            if (!btn) return;
                            var targetId = btn.getAttribute('data-subtab');
                            bar.querySelectorAll('.site-settings-subtab-btn').forEach(function(b) {
                                var isAct = b === btn;
                                b.classList.toggle('active', isAct);
                                b.style.background = isAct ? 'var(--primary-green)' : 'transparent';
                                b.style.color = isAct ? '#ffffff' : 'var(--text-main)';
                                b.style.fontWeight = isAct ? '700' : '600';
                            });
                            document.querySelectorAll('#admTabSiteSettings .site-settings-subpane').forEach(function(pane) {
                                pane.style.display = (pane.id === targetId) ? 'block' : 'none';
                            });
                        });
                    })();
                    </script>
                </section>

                <!-- =================================================================
                TAB 12: TỔNG HỢP TÍNH NĂNG & NHẬT KÝ CẬP NHẬT MỚI (CHỨC NĂNG MỚI ĐẦU MỤC)
                ================================================================= -->
                <section id="admTabFeatures" class="dash-tab-pane">
                    <div style="background: var(--bg-card); border-radius: var(--radius-md); border: 1px solid var(--border-color); padding: 24px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                        
                        <!-- Header & Nút Thêm Tính Năng Mới -->
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-bottom: 20px; flex-wrap: wrap;">
                            <div style="display: flex; align-items: center; gap: 14px;">
                                <div style="width: 44px; height: 44px; border-radius: 10px; background: rgba(139, 92, 246, 0.12); color: #8b5cf6; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                                </div>
                                <div>
                                    <h3 style="margin: 0; font-size: 17px; font-weight: 700; color: var(--text-color); display: flex; align-items: center; gap: 8px;">
                                        Tổng Hợp Tính Năng & Nhật Ký Phát Triển Website
                                        <span class="badge badge-green" style="font-size: 11px;">v<?php echo (defined('MUOP_THEME_VERSION') ? MUOP_THEME_VERSION : '2.5.0'); ?></span>
                                    </h3>
                                    <p style="margin: 4px 0 0; font-size: 13px; color: var(--text-muted);">
                                        Liệt kê đầy đủ mọi tính năng, chức năng của website. Mọi cập nhật hay chức năng mới luôn được tự động hiển thị ở đầu trang.
                                    </p>
                                </div>
                            </div>
                            <div>
                                <button type="button" class="btn btn-primary btn-sm" id="btnToggleAddFeatureBox" style="display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="fa-solid fa-plus"></i> Thêm Tính Năng / Nâng Cấp Mới
                                </button>
                            </div>
                        </div>

                        <!-- Form Thêm Tính Năng Mới (Mặc định ẩn, bấm nút để mở) -->
                        <div id="boxAdminAddFeature" style="display: none; background: var(--pastel-green); padding: 20px; border-radius: var(--radius-md); border: 1.5px solid var(--primary-green); margin-bottom: 24px; box-shadow: var(--shadow-sm);">
                            <div style="font-weight: 700; font-size: 14px; color: var(--primary-green); margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between;">
                                <span><i class="fa-solid fa-bullhorn"></i> Ghi Nhận Tính Năng / Nâng Cấp Hệ Thống Mới</span>
                                <button type="button" id="btnCloseAddFeatureBox" style="background: none; border: none; font-size: 16px; color: var(--text-muted); cursor: pointer;"><i class="fa-solid fa-xmark"></i></button>
                            </div>
                            <form id="formAdminAddFeature">
                                <div style="display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                                    <div>
                                        <label class="form-label" style="font-size: 12px; font-weight: 600;">Tên Tính Năng / Chức Năng</label>
                                        <input type="text" name="title" class="form-input" placeholder="Ví dụ: Tự động gửi thông báo khi có chương mới" required />
                                    </div>
                                    <div>
                                        <label class="form-label" style="font-size: 12px; font-weight: 600;">Phiên Bản</label>
                                        <input type="text" name="version" class="form-input" value="v<?php echo (defined('MUOP_THEME_VERSION') ? MUOP_THEME_VERSION : '2.5.0'); ?>" placeholder="v2.2.47" />
                                    </div>
                                    <div>
                                        <label class="form-label" style="font-size: 12px; font-weight: 600;">Phân Hệ</label>
                                        <select name="category" class="form-input">
                                            <option value="Hệ Thống & Tự Động">Hệ Thống & Tự Động</option>
                                            <option value="Độc Giả (Reader)">Độc Giả (Reader)</option>
                                            <option value="Dịch Giả & Tác Giả">Dịch Giả & Tác Giả</option>
                                            <option value="Quản Trị Admin">Quản Trị Admin</option>
                                            <option value="Kiếm Tiền & Shopee">Kiếm Tiền & Shopee</option>
                                            <option value="Giao Diện & Mobile">Giao Diện & Mobile</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="form-label" style="font-size: 12px; font-weight: 600;">Huy Hiệu (Badge)</label>
                                        <select name="badge" class="form-input">
                                            <option value="MỚI">MỚI (New)</option>
                                            <option value="VỪA CẬP NHẬT">Vừa Cập Nhật</option>
                                            <option value="NÂNG CẤP">Nâng Cấp</option>
                                            <option value="HOT">Nổi Bật (Hot)</option>
                                        </select>
                                    </div>
                                </div>
                                <div style="margin-bottom: 12px;">
                                    <label class="form-label" style="font-size: 12px; font-weight: 600;">Mô Tả Chi Tiết Về Tính Năng / Cách Hoạt Động</label>
                                    <textarea name="description" class="form-input" rows="3" placeholder="Mô tả tóm tắt tính năng mới, lợi ích đem lại cho người dùng hoặc cách sử dụng..." style="width: 100%; font-family: inherit; font-size: 13px;" required></textarea>
                                </div>
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    <button type="button" class="btn btn-secondary btn-sm" id="btnCancelAddFeature">Hủy</button>
                                    <button type="submit" class="btn btn-primary btn-sm" id="btnSaveAddFeature">
                                        <i class="fa-solid fa-floppy-disk"></i> Lưu & Đưa Lên Đầu Mục Tính Năng
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- =============================================================
                             BỘ ĐỘNG CƠ TỐI ƯU HÓA HÌNH ẢNH TỰ ĐỘNG (AUTO IMAGE OPTIMIZER)
                             ============================================================= -->
                        <?php
                        $opt_stats = get_option('muop_image_opt_stats', array(
                            'total_files'       => 0,
                            'total_bytes_saved' => 0,
                            'history'           => array()
                        ));
                        $opt_mb_saved = round($opt_stats['total_bytes_saved'] / (1024 * 1024), 2);
                        ?>
                        <div style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%); border: 1.5px solid #10b981; border-radius: var(--radius-md); padding: 20px; margin-bottom: 26px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.08);">
                            <div style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 14px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 44px; height: 44px; border-radius: 10px; background: #10b981; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 20px; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.3);">
                                        <i class="fa-solid fa-file-image"></i>
                                    </div>
                                    <div>
                                        <h4 style="margin: 0; font-size: 16px; font-weight: 700; color: #065f46; display: flex; align-items: center; gap: 8px;">
                                            Động Cơ Tự Động Tối Ưu & Nén Hình Ảnh (Auto Image Optimizer)
                                            <span class="badge" style="background: #059669; color: #fff; font-size: 11px;">Hoạt Động 100%</span>
                                        </h4>
                                        <p style="margin: 3px 0 0; font-size: 13px; color: #047857;">
                                            Tự động nén chất lượng, xoay ảnh EXIF, xóa metadata GPS và sinh tệp WebP siêu nhẹ mỗi khi người dùng tải ảnh lên.
                                        </p>
                                    </div>
                                </div>
                                <div>
                                    <button type="button" class="btn btn-primary btn-sm" id="btnScanOptimizeLibrary" style="background: #059669; border-color: #059669; display: inline-flex; align-items: center; gap: 6px;">
                                        <i class="fa-solid fa-bolt"></i> Quét & Nén Thư Viện Ảnh Cũ
                                    </button>
                                </div>
                            </div>
                            
                            <!-- 4 Stats Boxes -->
                            <div class="adm-stat-cards-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px;">
                                <div style="background: #fff; border: 1px solid #a7f3d0; border-radius: 8px; padding: 12px 14px;">
                                    <span style="font-size: 11.5px; color: #64748b; font-weight: 600; display: block;">Ảnh Đã Tự Động Tối Ưu</span>
                                    <span id="optStatFiles" style="font-size: 18px; font-weight: 800; color: #065f46;"><?php echo number_format($opt_stats['total_files']); ?> ảnh</span>
                                </div>
                                <div style="background: #fff; border: 1px solid #a7f3d0; border-radius: 8px; padding: 12px 14px;">
                                    <span style="font-size: 11.5px; color: #64748b; font-weight: 600; display: block;">Dung Lượng Tiết Kiệm</span>
                                    <span id="optStatBytes" style="font-size: 18px; font-weight: 800; color: #059669;"><?php echo $opt_mb_saved; ?> MB</span>
                                </div>
                                <div style="background: #fff; border: 1px solid #a7f3d0; border-radius: 8px; padding: 12px 14px;">
                                    <span style="font-size: 11.5px; color: #64748b; font-weight: 600; display: block;">Tự Sinh Định Dạng WebP</span>
                                    <span style="font-size: 13.5px; font-weight: 700; color: #0284c7;"><i class="fa-solid fa-circle-check" style="color: #10b981;"></i> Sẵn Sàng (WebP 82%)</span>
                                </div>
                                <div style="background: #fff; border: 1px solid #a7f3d0; border-radius: 8px; padding: 12px 14px;">
                                    <span style="font-size: 11.5px; color: #64748b; font-weight: 600; display: block;">Xoay Chiều & Xóa GPS</span>
                                    <span style="font-size: 13.5px; font-weight: 700; color: #7c3aed;"><i class="fa-solid fa-shield-halved" style="color: #7c3aed;"></i> Tự Động EXIF Clean</span>
                                </div>
                            </div>
                            
                            <div id="scanOptimizeProgressBox" style="display: none; background: #fff; border: 1px solid #a7f3d0; border-radius: 8px; padding: 12px 14px; margin-top: 12px;">
                                <div style="display: flex; align-items: center; justify-content: space-between; font-size: 12.5px;">
                                    <span id="scanProgressMsg" style="font-weight: 600; color: #065f46;"><i class="fa-solid fa-spinner fa-spin"></i> Đang quét và tối ưu các tệp ảnh...</span>
                                </div>
                            </div>
                        </div>

                        <!-- =============================================================
                             1. ĐẦU MỤC: TÍNH NĂNG & NÂNG CẤP MỚI NHẤT (HIỂN THỊ Ở ĐẦU TRANG)
                             ============================================================= -->
                        <div style="margin-bottom: 30px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; border-bottom: 2px solid var(--pastel-green); padding-bottom: 8px;">
                                <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--primary-green); display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-fire" style="color: #ef4444;"></i> TÍNH NĂNG & CẬP NHẬT MỚI NHẤT
                                </h4>
                                <span style="font-size: 12px; color: var(--text-muted);">Tự động ưu tiên xếp ở vị trí đầu tiên</span>
                            </div>

                            <div id="admNewFeaturesContainer" style="display: flex; flex-direction: column; gap: 12px;">
                                <?php
                                $custom_features = get_option('muop_custom_feature_updates', array());
                                if (!empty($custom_features) && is_array($custom_features)) :
                                    foreach ($custom_features as $cf) :
                                ?>
                                    <div class="adm-feature-card is-custom-feature" data-id="<?php echo esc_attr($cf['id']); ?>" style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: var(--radius-md); padding: 16px 18px; display: flex; flex-direction: column; gap: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); transition: all 0.2s ease;">
                                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                <span class="badge badge-hot" style="font-size: 11px; font-weight: 800; padding: 3px 8px; letter-spacing: 0.5px;"><?php echo esc_html($cf['badge'] ?: 'MỚI'); ?></span>
                                                <span class="badge badge-approved" style="font-size: 11px;"><?php echo esc_html($cf['version']); ?></span>
                                                <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;"><?php echo esc_html($cf['category']); ?></span>
                                                <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);"><?php echo esc_html($cf['title']); ?></h5>
                                            </div>
                                            <div style="display: flex; align-items: center; gap: 8px;">
                                                <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> <?php echo esc_html($cf['created_at']); ?></span>
                                                <button type="button" class="btn btn-secondary btn-xs btn-delete-custom-feature" data-id="<?php echo esc_attr($cf['id']); ?>" style="color: #ef4444; border-color: #fecaca; background: #fff5f5;" title="Xóa cập nhật này">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.6;">
                                            <?php echo nl2br(esc_html($cf['description'])); ?>
                                        </p>
                                    </div>
                                <?php 
                                    endforeach;
                                endif; 
                                ?>

                                <!-- Danh sách các tính năng vừa mới nâng cấp của hệ thống -->
                                <!-- v2.2.78: Tự Động Nén & Tối Ưu Hóa Hình Ảnh Toàn Diện -->
                                <div class="adm-feature-card" style="background: #f0fdf4; border: 1.5px solid #10b981; border-radius: var(--radius-md); padding: 18px 20px; display: flex; flex-direction: column; gap: 10px; box-shadow: 0 2px 8px rgba(16, 185, 129, 0.08);">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-hot" style="font-size: 11px; font-weight: 800; padding: 3px 8px; background: #ef4444; color: #fff;">MỚI</span>
                                            <span class="badge badge-approved" style="font-size: 11px; background: #10b981; color: #fff;">v2.2.78</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Hiệu Năng & Tối Ưu Media</span>
                                            <h5 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-color);">Động Cơ Tự Động Tối Ưu & Nén Hình Ảnh Mỗi Khi Tải Lên (Auto Image Optimizer)</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #059669; font-weight: 600;"><i class="fa-regular fa-clock"></i> Mới cập nhật</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.65;">
                                        Tự động xử lý, nén dung lượng và tối ưu hóa 100% hình ảnh ngay khi được tải lên website (Ảnh bìa truyện mới & chỉnh sửa, ảnh đại diện Avatar người dùng / nhóm dịch, ảnh hóa đơn chuyển khoản lương, ảnh thư viện Media).
                                        Hệ thống vận hành với <strong>4 lớp tối ưu thông minh</strong>:
                                        (1) <em>Giới hạn kích thước tối đa</em> (Max 1600x2400px, thu nhỏ tỷ lệ mượt mà);
                                        (2) <em>Xoay ảnh đúng chiều tự động</em> dựa trên thông tin EXIF chụp từ điện thoại iPhone/Android;
                                        (3) <em>Xóa bỏ hoàn toàn EXIF rác & tọa độ GPS</em> bảo vệ quyền riêng tư và tiết kiệm hàng trăm KB;
                                        (4) <em>Nén ảnh chất lượng cao</em> (Progressive JPEG 82%, PNG tối ưu, tự động sinh bản WebP đồng hành siêu nhẹ giảm tới 70-95% dung lượng).
                                        Đồng thời hỗ trợ <em>Nén ảnh nhanh phía trình duyệt (Client-side Canvas)</em> giúp người dùng tải ảnh lên trong chớp mắt mà không tốn dung lượng 4G/Wifi.
                                    </p>
                                </div>
                                <!-- v2.2.77: Kiểm Duyệt & Đánh Dấu Từ Nhạy Cảm Realtime -->
                                <div class="adm-feature-card" style="background: #f0fdf4; border: 1.5px solid #22c55e; border-radius: var(--radius-md); padding: 18px 20px; display: flex; flex-direction: column; gap: 10px; box-shadow: 0 2px 8px rgba(34, 197, 94, 0.08);">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-hot" style="font-size: 11px; font-weight: 800; padding: 3px 8px; background: #ef4444; color: #fff;">MỚI</span>
                                            <span class="badge badge-approved" style="font-size: 11px; background: #22c55e; color: #fff;">v2.2.77</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Kiểm Duyệt & AI Moderation</span>
                                            <h5 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-color);">Hệ Thống Kiểm Duyệt & Đánh Dấu Từ Nhạy Cảm Trực Quan (Real-time Highlighter)</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #16a34a; font-weight: 600;"><i class="fa-regular fa-clock"></i> Mới cập nhật</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.65;">
                                        Tự động quét và phát hiện các từ nhạy cảm (18+, thô tục, bạo lực, ma túy, vi phạm chính sách) ngay khi soạn thảo hoặc tải lên chương truyện. Tích hợp bảng xem trước toàn văn <strong>đánh dấu trực tiếp (Inline Highlighted Box)</strong> với viền đỏ phát sáng và đánh số thứ tự vi phạm rõ ràng kèm thanh chip từ khóa thông minh hỗ trợ cuộn mượt (smooth scroll) & nhấp nháy phát sáng đúng vị trí. Đặc biệt, trang bị nút 1-chạm <strong>« ⚡ Sửa Hết Bằng Dấu (.) »</strong> giúp tự động mã hóa an toàn toàn bộ bài viết chỉ trong một tích tắc mà không cần sửa thủ công từng từ.
                                    </p>
                                </div>

                                <!-- v2.2.77: Bắt Buộc Duyệt Nội Dung Trước Khi Đăng Chương -->
                                <div class="adm-feature-card" style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: var(--radius-md); padding: 18px 20px; display: flex; flex-direction: column; gap: 10px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-hot" style="font-size: 11px; font-weight: 800; padding: 3px 8px;">MỚI</span>
                                            <span class="badge badge-approved" style="font-size: 11px;">v2.2.77</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Bảo Mật Nội Dung CMS</span>
                                            <h5 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-color);">Cơ Chế Bắt Buộc Duyệt Nội Dung An Toàn Trước Khi Đăng Chương (Approval Flow)</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> Mới cập nhật</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.65;">
                                        Quy trình đăng tải chương mới được nâng cấp với cơ chế chốt chặn bảo mật 2 lớp nghiêm ngặt (Client JS & Backend PHP): Khi người dùng bấm <strong>"Thêm Chương Này"</strong> hoặc <strong>"Cập Nhật Chương"</strong>, hệ thống sẽ tự động rà soát toàn bộ nội dung. Nếu phát hiện vi phạm, hệ thống lập tức tạm dừng quá trình xuất bản và bật bảng soát lỗi trực quan để người đăng chỉnh sửa. Chỉ khi toàn bộ nội dung đã hoàn toàn sạch sẽ, hợp lệ thì chương mới được phép lưu vào cơ sở dữ liệu.
                                    </p>
                                </div>

                                <!-- v2.2.77: Quản Lý Danh Sách Từ Nhạy Cảm Trong Admin Portal -->
                                <div class="adm-feature-card" style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: var(--radius-md); padding: 18px 20px; display: flex; flex-direction: column; gap: 10px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-hot" style="font-size: 11px; font-weight: 800; padding: 3px 8px;">MỚI</span>
                                            <span class="badge badge-approved" style="font-size: 11px;">v2.2.77</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Quản Trị Admin</span>
                                            <h5 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--text-color);">Giao Diện Quản Lý Danh Sách Từ Nhạy Cảm Dành Riêng Cho Quản Trị Viên</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> Mới cập nhật</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.65;">
                                        Bổ sung phân hệ <strong>« Từ nhạy cảm »</strong> chuyên nghiệp ngay trên thanh điều hướng Admin Portal. Giao diện thiết kế dạng thẻ Card hiện đại chuẩn UX với huy hiệu "Từ cấm", phân loại theo nhóm (18+, Thô tục, Bạo lực, Khác), cùng menu nút 3 chấm dọc <code>⋮</code> cho phép chỉnh sửa hoặc xóa nhanh chóng. Tích hợp thanh tìm kiếm thời gian thực (Real-time Filter) và lưu trữ dữ liệu động trực tiếp trong Database, đồng bộ tức thì với bộ máy quét kiểm duyệt của website.
                                    </p>
                                </div>

                                <!-- v2.2.70: Vivu Crawler Tự Động Hóa -->
                                <div class="adm-feature-card" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 18px; display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-green" style="font-size: 11px; font-weight: 700; padding: 3px 8px;">NÂNG CẤP</span>
                                            <span class="badge badge-approved" style="font-size: 11px;">v2.2.70</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Tự Động Hóa Crawler</span>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Công Cụ Cào Truyện Tự Động Toàn Diện Vivu Crawler</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> Gần đây</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.6;">
                                        Bộ công cụ cào dữ liệu truyện thông minh Vivu Crawler: Hỗ trợ cào truyện theo link nhanh chóng (cả chế độ Cào nhanh AJAX và Cào ngầm Server-side), tự động bóc tách tiêu đề, tác giả, ảnh bìa, tóm tắt và toàn bộ danh sách chương kèm bộ lọc loại bỏ rác, watermark và quảng cáo tự động.
                                    </p>
                                </div>

                                <!-- v2.2.65: Quản Lý Thể Loại Nâng Cao & Modal Danh Sách -->
                                <div class="adm-feature-card" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 18px; display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-green" style="font-size: 11px; font-weight: 700; padding: 3px 8px;">NÂNG CẤP</span>
                                            <span class="badge badge-approved" style="font-size: 11px;">v2.2.65</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Danh Mục & Dữ Liệu</span>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Quản Lý Thể Loại Nâng Cao Kèm Modal Xem Chi Tiết Toàn Bộ Truyện</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> Gần đây</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.6;">
                                        Nâng cấp phân hệ Quản lý thể loại truyện với đầy đủ thao tác Thêm / Sửa / Xóa danh mục kèm slug tự động. Tích hợp Popup Modal xem nhanh danh sách toàn bộ truyện trực thuộc từng thể loại với đầy đủ thống kê số chương, lượt xem và trạng thái truyện.
                                    </p>
                                </div>

                                <!-- v2.2.60: Báo Lỗi Chương & Phản Hồi Trực Tuyến -->
                                <div class="adm-feature-card" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 18px; display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-green" style="font-size: 11px; font-weight: 700; padding: 3px 8px;">CẢI TIẾN</span>
                                            <span class="badge badge-approved" style="font-size: 11px;">v2.2.60</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Tương Tác & Chăm Sóc Độc Giả</span>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Hệ Thống Tiếp Nhận Báo Lỗi Chương Truyện & Hộp Thoại Phản Hồi Trực Tiếp</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> Gần đây</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.6;">
                                        Phân hệ tiếp nhận và xử lý báo lỗi chương truyện trực tuyến: Cho phép độc giả báo các lỗi như chính tả, chương rỗng, lỗi hiển thị ảnh... Quản trị viên có thể theo dõi bảng danh sách chi tiết, nhập lời phản hồi gửi lại độc giả và đánh dấu trạng thái Đã xử lý / Chờ xử lý.
                                    </p>
                                </div>

                                <div class="adm-feature-card" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 18px; display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-green" style="font-size: 11px; font-weight: 700; padding: 3px 8px;">ĐÃ RA MẮT</span>
                                            <span class="badge badge-approved" style="font-size: 11px;">v2.2.47</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Giao Diện & Di Động</span>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Bộ Điều Khiển Kéo & Cuộn Ngang Cho Mọi Bảng Dữ Liệu (Scroll Controls)</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> Trước đó</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.6;">
                                        Tích hợp nút bấm mũi tên <strong>&lt;</strong> và <strong>&gt;</strong> kèm hiệu ứng kéo chuột mượt mà cho mọi bảng dữ liệu (Quản lý truyện, Người dùng, Thể loại, Lịch sử tách chương, Doanh thu...). Tự động nhận diện khi nội dung bị tràn trên điện thoại hoặc khi thu nhỏ cửa sổ trình duyệt, giúp thao tác duyệt dữ liệu cực kỳ thuận tiện.
                                    </p>
                                </div>

                                <div class="adm-feature-card" style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: var(--radius-md); padding: 16px 18px; display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-hot" style="font-size: 11px; font-weight: 800; padding: 3px 8px;">MỚI</span>
                                            <span class="badge badge-approved" style="font-size: 11px;">v2.2.47</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Tiện Ích Admin</span>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Nút Bấm Nổi Cuộn Nhanh Lên Đầu Trang (Back To Top Button)</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> Hôm nay</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.6;">
                                        Nút bấm hình tròn thanh lịch nổi ở góc dưới bên phải màn hình trên toàn bộ trang quản trị Admin. Tự động xuất hiện mượt mà khi cuộn trang xuống và cho phép quay về đầu trang ngay lập tức chỉ với 1 cú click.
                                    </p>
                                </div>

                                <div class="adm-feature-card" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 18px; display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-green" style="font-size: 11px; font-weight: 700; padding: 3px 8px;">VỪA CẬP NHẬT</span>
                                            <span class="badge badge-approved" style="font-size: 11px;">v2.2.46</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Tự Động Hóa</span>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Công Cụ Tự Động Tách Truyện Thành Các Chương Nhỏ Chuẩn Xác</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> Gần đây</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.6;">
                                        Tự động phân tách truyện thành từng chương mục tiêu ~2,500 từ (random ±150 từ), ngắt chuẩn xác tại dấu chấm cuối câu hoặc ngắt đoạn mà không bị cụt câu. Hỗ trợ tải trực tiếp tệp Word (.docx, .doc), .pdf, .txt hoặc dán văn bản và lưu trữ bảng lịch sử tách chương với khả năng xem lại / tải file về máy.
                                    </p>
                                </div>

                                <div class="adm-feature-card" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 18px; display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-green" style="font-size: 11px; font-weight: 700; padding: 3px 8px;">VỪA CẬP NHẬT</span>
                                            <span class="badge badge-approved" style="font-size: 11px;">v2.2.45</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Nội Dung CMS</span>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Quản Trị Động 4 Trang Nội Dung Chính Sách & Thông Tin Website</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> Gần đây</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.6;">
                                        Cho phép Quản Trị Viên chỉnh sửa trực tiếp nội dung Điều khoản dịch vụ, Giới thiệu website, Chính sách bảo mật và Thông tin liên hệ ngay trên Admin Portal, dữ liệu được đồng bộ hóa tức thì sang các trang tĩnh ngoài giao diện người dùng.
                                    </p>
                                </div>

                                <div class="adm-feature-card" style="background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 18px; display: flex; flex-direction: column; gap: 8px;">
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="badge badge-green" style="font-size: 11px; font-weight: 700; padding: 3px 8px;">VỪA CẬP NHẬT</span>
                                            <span class="badge badge-approved" style="font-size: 11px;">v2.2.44</span>
                                            <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">Bảo Mật & Thao Tác</span>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Menu 3 Chấm Dọc Tinh Gọn & Modal Chi Tiết Đa Năng</h5>
                                        </div>
                                        <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> Gần đây</span>
                                    </div>
                                    <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.6;">
                                        Chuyển đổi toàn bộ nút hành động cồng kềnh sang menu 3 chấm dọc nhỏ gọn cho Thể loại truyện, Người dùng và Quản lý truyện. Tích hợp popup chi tiết, xác nhận an toàn trước khi khóa/mở khóa tài khoản, đổi trạng thái và xóa nội dung.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- =============================================================
                             2. DANH MỤC TỔNG HỢP TOÀN BỘ CHỨC NĂNG HỆ THỐNG THEO PHÂN HỆ
                             ============================================================= -->
                        <div>
                            <div style="margin-bottom: 16px; border-bottom: 2px solid var(--pastel-green); padding-bottom: 8px;">
                                <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--primary-green); display: flex; align-items: center; gap: 8px;">
                                    <i class="fa-solid fa-layer-group"></i> TỔNG HỢP TẤT CẢ TÍNH NĂNG & CHỨC NĂNG HỆ THỐNG
                                </h4>
                            </div>

                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px;">
                                
                                <!-- Card 1: Phân Hệ Độc Giả -->
                                <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                                        <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(59, 130, 246, 0.1); color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                            <i class="fa-solid fa-book-open-reader"></i>
                                        </div>
                                        <div>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Phân Hệ Độc Giả (Reader)</h5>
                                            <span style="font-size: 11.5px; color: var(--text-muted);">Trải nghiệm đọc truyện hoàn hảo</span>
                                        </div>
                                    </div>
                                    <ul style="margin: 0; padding-left: 18px; font-size: 13px; color: var(--text-muted); line-height: 1.8;">
                                        <li>Đọc truyện Zhihu đa chương mượt mà, lưu lịch sử đọc.</li>
                                        <li>Chế độ Giao diện Sáng / Tối (Dark / Light Mode) bảo vệ mắt.</li>
                                        <li>Bình luận và chấm điểm đánh giá số sao cho truyện.</li>
                                        <li>Bảo vệ bản quyền: Khóa bôi đen, chống chuột phải, chặn phím tắt F12.</li>
                                        <li>Báo lỗi chương truyện trực tuyến tới Quản trị viên.</li>
                                        <li>Mục tìm kiếm truyện thông minh theo từ khóa và thể loại.</li>
                                    </ul>
                                </div>

                                <!-- Card 2: Phân Hệ Dịch Giả & Tác Giả -->
                                <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                                        <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(16, 185, 129, 0.1); color: #059669; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                            <i class="fa-solid fa-pen-fancy"></i>
                                        </div>
                                        <div>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Phân Hệ Dịch Giả (Creators)</h5>
                                            <span style="font-size: 11.5px; color: var(--text-muted);">Sáng tạo nội dung & nhận nhuận bút</span>
                                        </div>
                                    </div>
                                    <ul style="margin: 0; padding-left: 18px; font-size: 13px; color: var(--text-muted); line-height: 1.8;">
                                        <li>Cổng đăng truyện & tạo chương mới chuẩn SEO dễ dàng.</li>
                                        <li>Hệ thống tính tiền lương tự động 8đ / lượt đọc view thực tế.</li>
                                        <li>Trang hồ sơ dịch giả và cập nhật tài khoản ngân hàng nhận tiền.</li>
                                        <li>Quản lý thông tin nhóm dịch (Team dịch) trực thuộc.</li>
                                        <li>Nhận thông báo thanh toán lương kèm ảnh bill chuyển khoản.</li>
                                    </ul>
                                </div>

                                <!-- Card 3: Phân Hệ Quản Trị Hệ Thống -->
                                <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                                        <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(139, 92, 246, 0.1); color: #7c3aed; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                            <i class="fa-solid fa-screwdriver-wrench"></i>
                                        </div>
                                        <div>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Quản Trị Hệ Thống (Admin CMS)</h5>
                                            <span style="font-size: 11.5px; color: var(--text-muted);">Điều hành và kiểm soát toàn diện</span>
                                        </div>
                                    </div>
                                    <ul style="margin: 0; padding-left: 18px; font-size: 13px; color: var(--text-muted); line-height: 1.8;">
                                        <li>Báo cáo Thống kê & Phân tích tổng thể lượt đọc và người dùng.</li>
                                        <li>Quản lý truyện: Duyệt truyện, đổi trạng thái, sửa mô tả, ẩn truyện.</li>
                                        <li>Quản lý người dùng: Phân quyền, Khóa/Mở khóa tài khoản an toàn.</li>
                                        <li>Quản lý Thể loại truyện kèm popup xem truyện trực thuộc.</li>
                                        <li>Quản lý danh sách Từ nhạy cảm & thiết lập bộ từ cấm động.</li>
                                        <li>Duyệt chi lương dịch giả có tải ảnh bill chuyển khoản xác nhận.</li>
                                        <li>Phát thông báo hệ thống và xử lý báo lỗi chương truyện.</li>
                                    </ul>
                                </div>

                                <!-- Card 4: Tự Động Hóa & Tiện Ích -->
                                <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                                        <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(245, 158, 11, 0.1); color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                            <i class="fa-solid fa-gears"></i>
                                        </div>
                                        <div>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Tự Động Hóa (Automation & Tools)</h5>
                                            <span style="font-size: 11.5px; color: var(--text-muted);">Công cụ hỗ trợ năng suất cao</span>
                                        </div>
                                    </div>
                                    <ul style="margin: 0; padding-left: 18px; font-size: 13px; color: var(--text-muted); line-height: 1.8;">
                                        <li>Công cụ cào truyện tự động thông minh Vivu Crawler đa luồng.</li>
                                        <li>Kiểm duyệt từ nhạy cảm Real-time & Sửa nhanh 1-chạm bằng dấu (.).</li>
                                        <li>Cơ chế bắt buộc duyệt nội dung an toàn trước khi đăng chương.</li>
                                        <li>Tự động tách truyện thành các chương từ file Word/PDF/Text.</li>
                                        <li>Thuật toán random ±150 từ ngắt chuẩn tại dấu câu kết thúc.</li>
                                        <li>Lưu lịch sử tách chương với khả năng xem lại và tải file txt.</li>
                                        <li>Bộ điều khiển cuộn ngang bảng dữ liệu trên điện thoại.</li>
                                        <li>Nút bấm nổi cuộn nhanh lên đầu trang (Back to top).</li>
                                    </ul>
                                </div>

                                <!-- Card 5: Tiếp Thị Liên Kết & Kiếm Tiền -->
                                <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                                        <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(239, 68, 68, 0.1); color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                            <i class="fa-solid fa-sack-dollar"></i>
                                        </div>
                                        <div>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Tiếp Thị & Doanh Thu (Affiliate)</h5>
                                            <span style="font-size: 11.5px; color: var(--text-muted);">Mô hình hóa dòng doanh thu</span>
                                        </div>
                                    </div>
                                    <ul style="margin: 0; padding-left: 18px; font-size: 13px; color: var(--text-muted); line-height: 1.8;">
                                        <li>Cấu hình liên kết tiếp thị Shopee & TikTok Shop.</li>
                                        <li>Cơ chế bắt buộc độc giả click link để mở khóa ở Chương 2, 5, 8...</li>
                                        <li>Ghi nhận địa chỉ IP, trình duyệt và chương khi độc giả click.</li>
                                        <li>Thống kê tổng lượt click và nhật ký tương tác thời gian thực.</li>
                                    </ul>
                                </div>

                                <!-- Card 6: Bảo Mật & Nền Tảng -->
                                <div style="background: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                                        <div style="width: 36px; height: 36px; border-radius: 8px; background: rgba(14, 165, 233, 0.1); color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 16px;">
                                            <i class="fa-solid fa-shield-halved"></i>
                                        </div>
                                        <div>
                                            <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">Bảo Mật & Hạ Tầng (Security)</h5>
                                            <span style="font-size: 11.5px; color: var(--text-muted);">Hiệu năng cao & vận hành an toàn</span>
                                        </div>
                                    </div>
                                    <ul style="margin: 0; padding-left: 18px; font-size: 13px; color: var(--text-muted); line-height: 1.8;">
                                        <li>Thiết kế tương thích Responsive chuẩn Mobile-First 100%.</li>
                                        <li>Xác thực mã Nonce và phân quyền vai trò cho mọi AJAX REST API.</li>
                                        <li>Xử lý làm sạch và kiểm tra dữ liệu đầu vào chống SQLi & XSS.</li>
                                        <li>Tối ưu hóa tài nguyên tĩnh (CSS, JS, Fonts) với bộ đệm versioning.</li>
                                    </ul>
                                </div>

                            </div>
                        </div>

                    </div>
                </section>

                <!-- =================================================================
                     TAB: THÙNG RÁC HỆ THỐNG (LƯU TRỮ 15 NGÀY) (MỚI)
                     ================================================================= -->
                <section id="admTabTrash" class="dash-tab-pane">
                    <div class="adm-subview-panel">
                        <!-- 1. Header & Giới thiệu tính năng -->
                        <div class="db-splitter-container" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 20px 24px; box-shadow: var(--shadow-sm); margin-bottom: 20px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 44px; height: 44px; border-radius: 10px; background: #fee2e2; color: #ef4444; display: flex; align-items: center; justify-content: center; font-size: 20px;">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </div>
                                    <div>
                                        <h3 style="margin: 0; font-size: 16.5px; font-weight: 700; color: var(--text-color);">Thùng Rác Hệ Thống (Lưu Trữ An Toàn 15 Ngày)</h3>
                                        <p style="margin: 3px 0 0; font-size: 13px; color: var(--text-muted);">
                                            Mọi truyện, chương hoặc file khi bị xóa sẽ được giữ tại đây trong <strong>15 ngày</strong>. Sau 15 ngày hệ thống sẽ tự động xóa vĩnh viễn khỏi hosting.
                                        </p>
                                    </div>
                                </div>
                                <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
                                    <button type="button" class="btn btn-outline btn-sm" id="btnEmptyAllTrash" style="color: #dc2626; border-color: #fca5a5; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;" title="Xóa vĩnh viễn toàn bộ mục trong thùng rác và giải phóng ổ đĩa">
                                        <i class="fa-solid fa-trash-can"></i> Dọn Sạch Thùng Rác (Xóa Tất Cả)
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" id="btnRefreshTrashList">
                                        <i class="fa-solid fa-arrow-rotate-right"></i> Làm mới
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Thẻ KPI thống kê Thùng rác -->
                        <div class="adm-stat-cards-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
                            <!-- Card 1: Số mục trong thùng rác -->
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Mục Đang Trong Thùng Rác</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #fee2e2; color: #ef4444; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-box-archive"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #ef4444; margin-top: 6px;" id="statTrashCount">0 mục</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Có thể khôi phục bất cứ lúc nào</div>
                            </div>

                            <!-- Card 2: Dung lượng chờ giải phóng -->
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Dung Lượng Chờ Giải Phóng</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-hard-drive"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #d97706; margin-top: 6px;" id="statTrashSize">0 B</div>
                                <div style="font-size: 12px; color: #d97706; margin-top: 4px;">Sẽ được giải phóng khi xóa vĩnh viễn</div>
                            </div>

                            <!-- Card 3: Chính sách tự động xóa 15 ngày -->
                            <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; box-shadow: var(--shadow-sm);">
                                <div style="display: flex; align-items: center; justify-content: space-between;">
                                    <span style="font-size: 12px; color: var(--text-muted); font-weight: 700;">Chính Sách Tự Động Xóa</span>
                                    <span style="width: 32px; height: 32px; border-radius: 8px; background: #f0fdf4; color: #16a34a; display: flex; align-items: center; justify-content: center; font-size: 14px;"><i class="fa-solid fa-clock-rotate-left"></i></span>
                                </div>
                                <div style="font-size: 26px; font-weight: 800; color: #16a34a; margin-top: 6px;">15 Ngày</div>
                                <div style="font-size: 12px; color: var(--text-muted); margin-top: 4px;">Tự động thanh trừng sau 15 ngày kể từ ngày xóa</div>
                            </div>
                        </div>

                        <!-- 3. Bộ lọc theo loại & Tìm kiếm -->
                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
                            <div class="adm-story-filter-pills" id="trashFilterPills">
                                <button type="button" class="btn-story-filter-pill active" data-trash-type="all">
                                    <i class="fa-solid fa-layer-group"></i> Tất cả
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-trash-type="story">
                                    <i class="fa-solid fa-book" style="color: #0284c7;"></i> Truyện
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-trash-type="chapter">
                                    <i class="fa-solid fa-file-lines" style="color: #10b981;"></i> Chương
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-trash-type="audio">
                                    <i class="fa-solid fa-headphones" style="color: #0891b2;"></i> File Audio
                                </button>
                                <button type="button" class="btn-story-filter-pill" data-trash-type="image">
                                    <i class="fa-solid fa-image" style="color: #8b5cf6;"></i> File Ảnh
                                </button>
                            </div>
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <input type="text" id="trashSearchInput" class="form-input" placeholder="Tìm kiếm trong thùng rác..." style="height: 32px; font-size: 12.5px; width: 220px;" />
                            </div>
                        </div>

                        <!-- 4. Bảng danh sách mục trong Thùng rác -->
                        <div class="table-responsive db-table-container">
                            <table class="data-table db-data-table" id="tableTrashList" style="width: 100%; font-size: 13px;">
                                <thead>
                                    <tr>
                                        <th style="width: 45px; text-align: center;">STT</th>
                                        <th style="min-width: 240px;">Tên Mục / File Đã Xóa</th>
                                        <th style="width: 120px; text-align: center;">Phân Loại</th>
                                        <th style="width: 120px; text-align: center;">Dung Lượng</th>
                                        <th style="width: 150px; text-align: center;">Ngày Xóa</th>
                                        <th style="width: 170px; text-align: center;">Thời Gian Còn Lại</th>
                                        <th style="width: 190px; text-align: center;">Thao Tác</th>
                                    </tr>
                                </thead>
                                <tbody id="trashListTbody">
                                    <tr>
                                        <td colspan="7" style="text-align: center; padding: 36px; color: var(--text-muted);">
                                            <i class="fa-solid fa-trash-can" style="font-size: 24px; opacity: 0.4; margin-bottom: 8px; display: block;"></i>
                                            Thùng rác hiện đang trống.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </section>

            </div>

            <!-- 4. FOOTER CỦA MAIN WORKSPACE THEO ĐÚNG ẢNH 2 -->
            <footer class="admin-db-footer">
                <div class="admin-db-footer-left">
                    <span>© <?php echo date('Y'); ?> <strong>Tiệm Trà Hoa Đào Web Novel</strong></span>
                    <span class="admin-db-footer-divider">•</span>
                    <span>Hệ Thống Quản Trị Cơ Sở Dữ Liệu CMS</span>
                </div>
                <div class="admin-db-footer-right">
                    <span class="db-status-dot"></span>
                    <span class="db-status-text">Hệ thống vận hành ổn định</span>
                    <span class="admin-db-footer-divider">•</span>
                    <span class="db-version-badge">v<?php echo (defined('MUOP_THEME_VERSION') ? MUOP_THEME_VERSION : '2.5.0'); ?></span>
                </div>
            </footer>
        </section>
    </div>
</div>

<!-- NÚT BẤM CUỘN LÊN ĐẦU TRANG (BACK TO TOP) CHO TOÀN BỘ TRANG QUẢN TRỊ ADMIN (HÌNH 4/5) -->
<button type="button" id="adminBackToTop" class="admin-back-to-top" title="Cuộn lên đầu trang" aria-label="Cuộn lên đầu trang">
    <i class="fa-solid fa-chevron-up"></i>
</button>

<!-- =========================================================================
     MODAL POPUP 1: ADMIN THANH TOÁN LƯƠNG & GỬI BILL CHUYỂN KHOẢN
     ========================================================================= -->
<div id="admModalPaySalary" class="modal-backdrop" style="display: none; align-items: center; justify-content: center; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 99999; padding: 16px;">
    <div class="modal-content" style="background: var(--bg-card); width: 100%; max-width: 480px; border-radius: var(--radius-md); box-shadow: var(--shadow-lg); border: 1px solid var(--border-color); overflow: hidden; padding: 0;">
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; justify-content: space-between; background: var(--pastel-green);">
            <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--primary-green); display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-money-bill-transfer"></i> Quyết Toán & Tải Lên Bill Nhuận Bút
            </h4>
            <button type="button" class="btn-close-modal" id="btnClosePayModal" style="background: none; border: none; font-size: 18px; color: var(--text-muted); cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="formAdminPaySalary" style="padding: 20px;">
            <input type="hidden" name="translator_id" id="payTranslatorId" value="" />
            <input type="hidden" name="views" id="payViews" value="0" />
            
            <div class="form-group" style="margin-bottom: 12px;">
                <label class="form-label" style="font-size: 12.5px; font-weight: 600;">Dịch Giả Nhận Tiền:</label>
                <input type="text" id="payTranslatorName" class="form-input" readonly style="background: var(--bg-body); font-weight: 700;" />
            </div>

            <div class="form-group" style="margin-bottom: 12px;">
                <label class="form-label" style="font-size: 12.5px; font-weight: 600;">Thông Tin Ngân Hàng Nhận:</label>
                <input type="text" id="payBankInfo" class="form-input" readonly style="background: var(--bg-body); font-size: 12.5px;" />
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 12px;">
                <div class="form-group" style="margin: 0;">
                    <label class="form-label" style="font-size: 12.5px; font-weight: 600;">Kỳ Thanh Toán: <span style="color: #dc2626;">*</span></label>
                    <input type="text" name="period" id="payPeriod" class="form-input" required />
                </div>
                <div class="form-group" style="margin: 0;">
                    <label class="form-label" style="font-size: 12.5px; font-weight: 600;">Số Tiền (VNĐ): <span style="color: #dc2626;">*</span></label>
                    <input type="number" name="amount" id="payAmount" class="form-input" required style="font-weight: 700; color: #2E7D32;" />
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label class="form-label" style="font-size: 12.5px; font-weight: 600;">Ảnh Biên Lai / Bill Đã Chuyển Khoản: <span style="color: #dc2626;">*</span></label>
                <input type="file" name="bill_image" id="payBillFile" accept="image/*" class="form-input" required style="padding: 6px;" />
            </div>

            <div class="form-group" style="margin-bottom: 18px;">
                <label class="form-label" style="font-size: 12.5px; font-weight: 600;">Ghi Chú Cho Dịch Giả (Tùy chọn):</label>
                <textarea name="note" class="form-input" rows="2" placeholder="VD: Đã chuyển khoản qua MB Bank lúc 14h..."></textarea>
            </div>

            <div id="payStatusMsg" style="font-size: 12.5px; margin-bottom: 12px; display: none;"></div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn btn-secondary" id="btnCancelPayModal" style="padding: 8px 16px; font-size: 13px;">Hủy Bỏ</button>
                <button type="submit" class="btn btn-primary" id="btnSubmitPaySalary" style="padding: 8px 20px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-paper-plane"></i> Xác Nhận Thanh Toán
                </button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================
     MODAL POPUP 2: ADMIN PHẢN HỒI BÁO LỖI CHƯƠNG
     ========================================================================= -->
<div id="admModalReplyReport" class="modal-backdrop" style="display: none; align-items: center; justify-content: center; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 99999; padding: 16px;">
    <div class="modal-content" style="background: var(--bg-card); width: 100%; max-width: 460px; border-radius: var(--radius-md); box-shadow: var(--shadow-lg); border: 1px solid var(--border-color); overflow: hidden; padding: 0;">
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--border-light); display: flex; align-items: center; justify-content: space-between; background: var(--pastel-green);">
            <h4 style="margin: 0; font-size: 15px; font-weight: 700; color: var(--primary-green); display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-reply"></i> Phản Hồi Báo Lỗi Chương
            </h4>
            <button type="button" class="btn-close-modal" id="btnCloseReplyModal" style="background: none; border: none; font-size: 18px; color: var(--text-muted); cursor: pointer;">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="formAdminReplyReport" style="padding: 20px;">
            <input type="hidden" name="report_id" id="replyReportId" value="" />
            
            <div style="background: var(--pastel-green); padding: 10px 14px; border-radius: var(--radius-sm); margin-bottom: 14px; font-size: 12.5px;">
                Đang phản hồi cho: <strong id="replyStoryName"></strong>
            </div>

            <div class="form-group" style="margin-bottom: 14px;">
                <label class="form-label" style="font-size: 12.5px; font-weight: 600;">Nội Dung Phản Hồi: <span style="color: #dc2626;">*</span></label>
                <textarea name="reply_text" id="replyTextarea" class="form-input" rows="4" placeholder="Nhập phản hồi gửi độc giả và dịch giả..." required style="width: 100%;"></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 18px;">
                <label class="form-label" style="font-size: 12.5px; font-weight: 600;">Trạng Thái Xử Lý:</label>
                <select name="status" id="replyStatusSelect" class="form-input" style="width: 100%;">
                    <option value="resolved">Đã Xử Lý Xong (Resolved)</option>
                    <option value="pending">Đang Kiểm Tra (Pending)</option>
                </select>
            </div>

            <div id="replyStatusMsg" style="font-size: 12.5px; margin-bottom: 12px; display: none;"></div>

            <div style="display: flex; justify-content: flex-end; gap: 10px;">
                <button type="button" class="btn btn-secondary" id="btnCancelReplyModal" style="padding: 8px 16px; font-size: 13px;">Đóng</button>
                <button type="submit" class="btn btn-primary" id="btnSubmitReplyReport" style="padding: 8px 20px; font-size: 13px; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fa-solid fa-paper-plane"></i> Gửi Phản Hồi
                </button>
            </div>
        </form>
    </div>
</div>

<!-- =========================================================================
     MODAL: DANH SÁCH KHÁCH ĐANG TRUY CẬP WEB THỜI GIAN THỰC (REAL-TIME ONLINE)
========================================================================== -->
<div id="modalRealtimeOnlineVisitors" class="custom-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.65); z-index: 999999; align-items: center; justify-content: center; padding: 16px;">
    <div class="custom-modal-content" style="background: var(--bg-card); width: 100%; max-width: 900px; border-radius: var(--radius-md); box-shadow: var(--shadow-lg); border: 1px solid var(--border-color); overflow: hidden; max-height: 90vh; display: flex; flex-direction: column;">
        <!-- Modal Header -->
        <div class="modal-header-top-box" style="padding: 16px 20px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; background: #f0fdf4;">
            <div style="display: flex; align-items: center; gap: 10px;">
                <span class="live-pulse-dot" style="width: 10px; height: 10px; border-radius: 50%; background: #22c55e; display: inline-block;"></span>
                <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: #166534; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-users-viewfinder"></i> Khách Đang Truy Cập Website Hiện Tại (Thời Gian Thực)
                </h3>
            </div>
            <button type="button" class="btn-close-modal-online" style="background: none; border: none; font-size: 20px; color: var(--text-muted); cursor: pointer; padding: 4px;" title="Đóng">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Summary Bar -->
        <div style="background: #ffffff; padding: 12px 20px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
            <div style="display: flex; align-items: center; gap: 14px; font-size: 13.5px; flex-wrap: wrap;">
                <span>Tổng online: <strong id="modalOnlineTotalCount" style="color: #16a34a; font-size: 16px; font-weight: 800;">0</strong> người</span>
                <span style="color: var(--border-color);">|</span>
                <span style="color: #ea580c;">Khách vãng lai: <strong id="modalOnlineGuestsCount">0</strong></span>
                <span style="color: var(--border-color);">|</span>
                <span style="color: #7c3aed;">Thành viên: <strong id="modalOnlineMembersCount">0</strong></span>
            </div>
            <div style="display: flex; align-items: center; gap: 10px;">
                <span style="font-size: 11.5px; color: var(--text-muted);"><i class="fa-regular fa-clock"></i> <span id="modalOnlineServerTime">--:--:--</span></span>
                <button type="button" class="btn btn-outline btn-xs" id="btnRefreshOnlineVisitorsList" style="padding: 4px 10px; font-size: 12px; border-color: #86efac; color: #16a34a; font-weight: 600;">
                    <i class="fa-solid fa-rotate-right"></i> Làm mới
                </button>
            </div>
        </div>

        <!-- Table Container -->
        <div style="padding: 16px 20px; overflow-y: auto; flex: 1;">
            <div class="table-responsive db-table-container">
                <table class="data-table db-data-table" style="width: 100%; font-size: 13px;">
                    <thead>
                        <tr>
                            <th style="width: 45px; text-align: center;">STT</th>
                            <th style="width: 160px;">Người Đọc</th>
                            <th style="width: 120px;">Địa Chỉ IP</th>
                            <th style="width: 105px;">Thiết Bị</th>
                            <th>Trang Đang Xem</th>
                            <th style="width: 115px; text-align: center;">Hoạt Động</th>
                        </tr>
                    </thead>
                    <tbody id="modalOnlineVisitorsTbody">
                        <tr><td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải danh sách người online...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Footer -->
        <div style="padding: 12px 20px; border-top: 1px solid var(--border-color); background: var(--bg-card); display: flex; align-items: center; justify-content: space-between;">
            <span style="font-size: 12px; color: var(--text-muted);">
                <i class="fa-solid fa-circle-info" style="color: #16a34a;"></i> Danh sách tự động đếm các phiên hoạt động trong 5 phút gần nhất.
            </span>
            <button type="button" class="btn btn-secondary btn-close-modal-online" style="padding: 6px 18px; font-size: 13px;">Đóng</button>
        </div>
    </div>
</div>

<!-- =========================================================================
     MODAL POPUP: XEM CHI TIẾT DUNG LƯỢNG TỪNG CHƯƠNG CỦA BỘ TRUYỆN (MỚI)
     ========================================================================= -->
<div id="modalStoryChaptersStorage" class="custom-modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.65); z-index: 999999; align-items: center; justify-content: center; padding: 16px;">
    <div style="background: var(--bg-card); width: 100%; max-width: 950px; max-height: 90vh; border-radius: var(--radius-md); box-shadow: 0 10px 25px rgba(0,0,0,0.25); display: flex; flex-direction: column; overflow: hidden; animation: admModalIn 0.25s ease;">
        <!-- Modal Header -->
        <div style="padding: 16px 20px; border-bottom: 1px solid var(--border-color); display: flex; align-items: center; justify-content: space-between; background: var(--bg-main);">
            <div style="display: flex; align-items: center; gap: 12px;">
                <img id="modalStorageStoryCover" src="" alt="Bìa" style="width: 42px; height: 56px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color);" />
                <div>
                    <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--text-color);" id="modalStorageStoryTitle">...</h3>
                    <div style="margin-top: 4px; font-size: 12.5px; color: var(--text-muted); display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                        <span><i class="fa-solid fa-image"></i> Bìa: <strong id="modalStorageCoverSize" style="color: #8b5cf6;">--</strong></span>
                        <span><i class="fa-solid fa-file-lines"></i> Văn bản: <strong id="modalStorageTextSize" style="color: #16a34a;">--</strong></span>
                        <span><i class="fa-solid fa-headphones"></i> Audio: <strong id="modalStorageAudioSize" style="color: #0891b2;">--</strong></span>
                        <span style="background: #e0f2fe; color: #0284c7; padding: 2px 8px; border-radius: 4px; font-weight: 700;">
                            <i class="fa-solid fa-hard-drive"></i> Tổng: <span id="modalStorageGrandTotal">--</span>
                        </span>
                    </div>
                </div>
            </div>
            <button type="button" class="btn-close-modal-storage" style="background: none; border: none; font-size: 20px; color: var(--text-muted); cursor: pointer; padding: 4px 8px;" title="Đóng popup">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Modal Body: Bảng danh sách chương -->
        <div style="padding: 16px 20px; overflow-y: auto; flex: 1;">
            <div class="table-responsive db-table-container">
                <table class="data-table db-data-table" style="width: 100%; font-size: 13px;" id="tableModalStoryChaptersStorage">
                    <thead>
                        <tr>
                            <th style="width: 70px; text-align: center;">Chương #</th>
                            <th style="min-width: 200px;">Tiêu Đề Chương</th>
                            <th style="width: 90px; text-align: center;">Số Từ</th>
                            <th style="width: 110px; text-align: center;">Văn Bản</th>
                            <th style="width: 120px; text-align: center;">Audio</th>
                            <th style="width: 130px; text-align: center; color: #0284c7;">TỔNG DUNG LƯỢNG</th>
                            <th style="min-width: 160px; text-align: center;">Nghe Thử Audio</th>
                            <th style="width: 100px; text-align: center;">Thao Tác</th>
                        </tr>
                    </thead>
                    <tbody id="modalStoryChaptersStorageTbody">
                        <tr><td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải dữ liệu dung lượng từng chương...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Footer -->
        <div style="padding: 12px 20px; border-top: 1px solid var(--border-color); background: var(--bg-card); display: flex; align-items: center; justify-content: space-between;">
            <span style="font-size: 12px; color: var(--text-muted);">
                <i class="fa-solid fa-circle-info" style="color: #0284c7;"></i> Bấm "Chuyển thùng rác" nếu muốn xóa riêng chương đó mà không mất dữ liệu ngay lập tức.
            </span>
            <button type="button" class="btn btn-secondary btn-close-modal-storage" style="padding: 6px 18px; font-size: 13px;">Đóng</button>
        </div>
    </div>
</div>

<script>
// Inline JS for Admin Portal interactions
jQuery(document).ready(function($) {
  // Đảm bảo muopConfig luôn đầy đủ ajaxUrl, nonce và userId bảo mật
  window.muopConfig = window.muopConfig || {};
  if (!window.muopConfig.ajaxUrl) {
    window.muopConfig.ajaxUrl = '<?php echo esc_js(wp_make_link_relative(admin_url("admin-ajax.php"))); ?>';
  }
  if (!window.muopConfig.nonce) {
    window.muopConfig.nonce = '<?php echo esc_js(wp_create_nonce("muop_ajax_nonce")); ?>';
  }
  if (!window.muopConfig.userId) {
    window.muopConfig.userId = '<?php echo esc_js(get_current_user_id()); ?>';
  }
  if (!window.muopConfig.sessionToken) {
    window.muopConfig.sessionToken = '<?php echo esc_js(function_exists("wp_get_session_token") ? wp_get_session_token() : ""); ?>';
  }

  // Bắt buộc gửi cookie xác thực phiên quản trị và header qua tất cả request AJAX
  $.ajaxSetup({
    xhrFields: {
      withCredentials: true
    },
    beforeSend: function(xhr) {
      if (window.muopConfig && window.muopConfig.userId) {
        xhr.setRequestHeader('X-Muop-User', window.muopConfig.userId);
      }
      if (window.muopConfig && window.muopConfig.sessionToken) {
        xhr.setRequestHeader('X-Muop-Token', window.muopConfig.sessionToken);
      }
      if (window.muopConfig && window.muopConfig.nonce) {
        xhr.setRequestHeader('X-WP-Nonce', window.muopConfig.nonce);
      }
    }
  });

  // Safe helper xử lý toàn bộ các mã lỗi HTTP và phản hồi máy chủ
  function handleAjaxError(xhr, status, error, defaultMsg) {
    if (typeof window.handleAjaxError === 'function') {
      return window.handleAjaxError(xhr, status, error, defaultMsg);
    }
    try {
      if (xhr && xhr.responseJSON && xhr.responseJSON.data) {
        if (xhr.responseJSON.data.require_login) {
          setTimeout(function() {
            window.location.href = '<?php echo esc_js(home_url("/dang-nhap/?redirect_to=" . urlencode(home_url("/quan-ly-admin/")))); ?>';
          }, 1500);
          return 'Phiên làm việc đã hết hạn. Đang chuyển hướng bạn đến trang đăng nhập...';
        }
        if (xhr.responseJSON.data.message) {
          return xhr.responseJSON.data.message;
        }
      }
      if (xhr && xhr.responseText) {
        const raw = xhr.responseText.trim();
        if (raw === '-1' || raw === '0') {
          return 'Phiên làm việc đã hết hạn hoặc chưa đăng nhập. Vui lòng tải lại trang (F5)!';
        }
        const s = raw.indexOf('{');
        const e = raw.lastIndexOf('}');
        if (s !== -1 && e !== -1) {
          const parsed = JSON.parse(raw.substring(s, e + 1));
          if (parsed.data && parsed.data.message) return parsed.data.message;
          if (parsed.message) return parsed.message;
        }
      }
    } catch(e) {}
    if (xhr && xhr.status === 403) return 'Yêu cầu bị từ chối (403 Forbidden). Vui lòng tải lại trang!';
    if (xhr && xhr.status === 404) return 'Không tìm thấy máy chủ xử lý (404 Not Found).';
    if (xhr && (xhr.status === 504 || status === 'timeout')) return 'Máy chủ phản hồi quá thời gian quy định (Timeout).';
    if (xhr && xhr.status === 500) return 'Máy chủ gặp sự cố xử lý (500 Internal Error).';
    if (error && typeof error === 'string' && error.trim() && error.toLowerCase() !== 'error') {
      return 'Lỗi kết nối máy chủ: ' + error.trim();
    }
    return defaultMsg || 'Không thể kết nối với máy chủ. Vui lòng kiểm tra lại đường truyền mạng!';
  }
  // 1. UNIVERSAL TAB SWITCHING (FIX HÌNH 1: ĐẢM BẢO CHUYỂN TAB 100%)
  function switchAdminTab(tabId) {
    if (!tabId) return;
    const cleanId = tabId.replace(/^#/, '');
    const $btn = $('.dash-tab-btn[data-tab="' + cleanId + '"]');
    const $pane = $('#' + cleanId);
    if ($btn.length && $pane.length) {
      $('.dash-tab-btn').removeClass('active');
      $('.dash-tab-pane').removeClass('active');
      $btn.addClass('active');
      $pane.addClass('active');

      const tabLabelMap = {
        'admTabStories': 'Quản lý truyện',
        'admTabAnalytics': 'Thống kê & Phân tích lượt đọc',
        'admTabVisitorLogs': 'Quản lý khách đọc truyện',
        'admTabAudio': 'Quản lý audio',
        'admTabSiteSettings': 'Cài đặt trang web',
        'admTabTeams': 'Quản lý team dịch',
        'admTabSplitter': 'Tách truyện tự động',
        'admTabVivuCrawler': 'Công cụ lấy crawl tự động',
        'admTabUsers': 'Quản lý user',
        'admTabAffiliate': 'Link Shopee & TikTok',
        'admTabSalaries': 'Tiền lương dịch giả',
        'admTabGenres': 'Thể loại truyện',
        'admTabSensitiveWords': 'Quản lý từ nhạy cảm',
        'admTabComments': 'Bình luận & Đánh giá',
        'admTabReports': 'Báo lỗi chương',
        'admTabBroadcast': 'Thông báo hệ thống',
        'admTabFeatures': 'Tính năng & Cập nhật hệ thống',
        'admTabStorage': 'Quản lý dung lượng',
        'admTabTrash': 'Thùng rác hệ thống (Lưu 15 ngày)'
      };

      if (tabLabelMap[cleanId]) {
        $('#admActiveTabLabel').text(tabLabelMap[cleanId]);
      }

      // Sync toolbar groups
      $('.admin-toolbar-group').hide();
      if (cleanId === 'admTabStories') {
        $('#toolbarGroupStories').show();
      } else if (cleanId === 'admTabUsers') {
        $('#toolbarGroupUsers').show();
      } else if (cleanId === 'admTabGenres') {
        $('#toolbarGroupGenres').show();
      } else if (cleanId === 'admTabTeams') {
        $('#toolbarGroupTeams').show();
      } else if (cleanId === 'admTabSplitter') {
        $('#toolbarGroupSplitter').show();
        if (typeof syncSplitterHistoryFromDB === 'function') syncSplitterHistoryFromDB();
      } else if (cleanId === 'admTabVisitorLogs') {
        if (typeof loadVisitorLogs === 'function') loadVisitorLogs(1);
      } else if (cleanId === 'admTabAudio') {
        if (typeof loadAudioLogs === 'function') loadAudioLogs(1);
      } else if (cleanId === 'admTabStorage') {
        if (typeof loadStorageStats === 'function') loadStorageStats();
      } else if (cleanId === 'admTabTrash') {
        if (typeof loadTrashList === 'function') loadTrashList();
      } else if (cleanId === 'admTabVivuCrawler') {
        $('#toolbarGroupVivuCrawler').show();
      } else if (cleanId === 'admTabAnalytics') {
        $('#toolbarGroupAnalytics').show();
      } else {
        $('#toolbarGroupGeneric').show();
      }

      closeAdminSidebar();
    }
  }

  // Mobile Sidebar Drawer Management (Hình 2: Dấu đóng menu và lớp phủ)
  function openAdminSidebar() {
    $('#adminDbSidebar').addClass('mobile-open');
    $('#adminSidebarBackdrop').addClass('active');
    $('body').addClass('sidebar-modal-open');
  }

  function closeAdminSidebar() {
    $('#adminDbSidebar').removeClass('mobile-open');
    $('#adminSidebarBackdrop').removeClass('active');
    $('body').removeClass('sidebar-modal-open');
  }

  $(document).on('click', '.dash-tab-btn[data-tab]', function(e) {
    e.preventDefault();
    const tabId = $(this).attr('data-tab');
    if (!tabId) return;
    switchAdminTab(tabId);
    if (history.replaceState) {
      history.replaceState(null, null, '#' + tabId);
    } else {
      window.location.hash = '#' + tabId;
    }
  });

  if (window.location.hash) {
    switchAdminTab(window.location.hash);
  }
  $(window).on('hashchange', function() {
    if (window.location.hash) {
      switchAdminTab(window.location.hash);
    }
  });

  // Mở/Đóng mobile sidebar
  $('#btnAdminDbSidebarToggle').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    if ($('#adminDbSidebar').hasClass('mobile-open')) {
      closeAdminSidebar();
    } else {
      openAdminSidebar();
    }
  });

  $('#btnCloseAdminSidebar, #adminSidebarBackdrop').on('click', function(e) {
    e.preventDefault();
    closeAdminSidebar();
  });

  // Toggle create user box
  $('#btnToggleCreateUserBox, #btnCloseCreateUserBox').on('click', function() {
    $('#boxAdminCreateUser').slideToggle(200);
  });

  // 2. TEAM MANAGEMENT HANDLERS (HÌNH 1)
  $('#btnToggleCreateTeamBox, #btnCloseCreateTeamBox').on('click', function() {
    $('#boxAdminCreateTeam').slideToggle(200);
  });

  $('#formAdminCreateTeam').on('submit', function(e) {
    e.preventDefault();
    const $btn = $('#btnSubmitCreateTeam');
    const originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang tạo...');
    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: $(this).serialize() + '&action=muop_admin_action&sub_action=create_team&nonce=' + muopConfig.nonce,
      success: function(res) {
        $btn.prop('disabled', false).html(originalText);
        if (res.success) {
          muopAlert(res.data ? res.data.message : 'Tạo nhóm dịch thành công!', 'success', function() {
            window.location.reload();
          });
        } else {
          muopAlert(res.data ? res.data.message : 'Lỗi tạo nhóm dịch!', 'error');
        }
      },
      error: function(xhr, status, error) {
        $btn.prop('disabled', false).html(originalText);
        muopAlert(handleAjaxError(xhr, status, error, 'Lỗi kết nối máy chủ khi tạo nhóm!'), 'error');
      }
    });
  });

  $(document).on('click', '.btn-edit-team-trigger', function() {
    const teamId = $(this).data('team-id');
    const teamName = $(this).data('team-name');
    const teamDesc = $(this).data('team-desc');
    $('#editTeamId').val(teamId);
    $('#editTeamName').val(teamName);
    $('#editTeamDesc').val(teamDesc);
    $('#boxAdminEditTeam').slideDown(200);
    $('html, body').animate({ scrollTop: $('#boxAdminEditTeam').offset().top - 100 }, 300);
  });

  $('#btnCloseEditTeamBox').on('click', function() {
    $('#boxAdminEditTeam').slideUp(200);
  });

  $('#formAdminEditTeam').on('submit', function(e) {
    e.preventDefault();
    const $btn = $('#btnSubmitEditTeam');
    const originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang lưu...');
    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: $(this).serialize() + '&action=muop_admin_action&sub_action=update_team&nonce=' + muopConfig.nonce,
      success: function(res) {
        $btn.prop('disabled', false).html(originalText);
        if (res.success) {
          muopAlert(res.data ? res.data.message : 'Cập nhật nhóm dịch thành công!', 'success', function() {
            window.location.reload();
          });
        } else {
          muopAlert(res.data ? res.data.message : 'Lỗi cập nhật nhóm!', 'error');
        }
      },
      error: function(xhr, status, error) {
        $btn.prop('disabled', false).html(originalText);
        muopAlert(handleAjaxError(xhr, status, error, 'Lỗi kết nối máy chủ khi tạo nhóm!'), 'error');
      }
    });
  });

  $(document).on('click', '.btn-delete-team-trigger', function() {
    const teamId = $(this).data('team-id');
    const teamName = $(this).data('team-name') || '';
    const safeName = $('<div>').text(teamName).html();

    muopConfirm(
      'Bạn có chắc chắn muốn xóa nhóm dịch <strong style="color: #dc2626;">"' + safeName + '"</strong> không?<br><span style="font-size: 13px; color: var(--text-muted); display: block; margin-top: 6px;"><i class="fa-solid fa-triangle-exclamation" style="color: #f59e0b;"></i> Hành động này sẽ xóa nhóm dịch khỏi hệ thống và không thể hoàn tác!</span>',
      function() {
        $.ajax({
          url: muopConfig.ajaxUrl,
          type: 'POST',
          data: {
            action: 'muop_admin_action',
            sub_action: 'delete_team',
            team_id: teamId,
            nonce: muopConfig.nonce
          },
          success: function(res) {
            if (res.success) {
              muopAlert('Đã xóa nhóm dịch thành công!', 'success', function() {
                window.location.reload();
              });
            } else {
              muopAlert(res.data ? res.data.message : 'Lỗi xóa nhóm dịch!', 'error');
            }
          },
          error: function(xhr, status, error) {
            muopAlert(handleAjaxError(xhr, status, error, 'Lỗi kết nối máy chủ khi xóa nhóm!'), 'error');
          }
        });
      },
      null,
      {
        title: 'Xóa Nhóm Dịch?',
        confirmText: 'Xóa Vĩnh Viễn',
        cancelText: 'Hủy Bỏ',
        isDanger: true
      }
    );
  });

  $('#admTeamSearchInput').on('keyup input', function() {
    const q = $(this).val().toLowerCase().trim();
    $('.adm-team-row').each(function() {
      const name = $(this).data('team-name') || '';
      $(this).toggle(!q || name.indexOf(q) !== -1);
    });
  });

  // 3. CHAPTER SPLITTER HANDLERS (HÌNH 1 & LỊCH SỬ TÁCH CHƯƠNG)
  const SPLITTER_HISTORY_KEY = 'muop_splitter_history';

  // Drag & drop file vào Dropzone
  $('#splitterDropzone').on('click', function(e) {
    if (e.target.id === 'splitterFileInput') return;
    $('#splitterFileInput').trigger('click');
  });

  $('#splitterDropzone').on('dragover dragenter', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $(this).css({ borderColor: 'var(--primary-green)', background: '#f0fdf4' });
  });

  $('#splitterDropzone').on('dragleave drop', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $(this).css({ borderColor: '#cbd5e1', background: '#f8fafc' });
  });

  $('#splitterDropzone').on('drop', function(e) {
    if (e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.files.length) {
      const droppedFile = e.originalEvent.dataTransfer.files[0];
      const dataTransfer = new DataTransfer();
      dataTransfer.items.add(droppedFile);
      document.getElementById('splitterFileInput').files = dataTransfer.files;
      $('#splitterFileInput').trigger('change');
    }
  });

  $('#splitterFileInput').on('change', function() {
    if (this.files && this.files[0]) {
      const f = this.files[0];
      const ext = f.name.split('.').pop().toLowerCase();
      let icon = 'fa-file-lines';
      let iconColor = 'var(--primary-green)';
      if (ext === 'docx' || ext === 'doc') {
        icon = 'fa-file-word';
        iconColor = '#2563eb';
      } else if (ext === 'pdf') {
        icon = 'fa-file-pdf';
        iconColor = '#dc2626';
      }
      $('#splitterFileNameDisplay').html('<i class="fa-solid ' + icon + '" style="color: ' + iconColor + ';"></i> <strong>' + f.name + '</strong> (' + Math.round(f.size / 1024) + ' KB)');
    } else {
      $('#splitterFileNameDisplay').html('Kéo thả file truyện hoặc bấm vào đây để chọn file');
    }
  });

  // Thuật toán tách chương client-side dự phòng
  function clientSideSplitStory(textContent, targetWords) {
    targetWords = targetWords || 2500;
    textContent = (textContent || '').replace(/\r\n|\r/g, '\n').trim();
    if (!textContent) return null;

    const sentences = textContent.split(/(?<=[.!?])\s+|\n{2,}/g).filter(function(s) { return s.trim().length > 0; });
    if (!sentences.length) {
      sentences.push(textContent);
    }

    const chapters = [];
    let currChunk = '';
    let currWords = 0;
    let chapterNum = 1;
    let currTarget = targetWords + Math.floor(Math.random() * 301) - 150;

    for (let i = 0; i < sentences.length; i++) {
      const s = sentences[i].trim();
      if (!s) continue;
      const wordsInS = (s.match(/\S+/g) || []).length;

      if (currWords > 0 && (currWords + wordsInS) >= currTarget) {
        chapters.push({
          number: chapterNum,
          title: 'Chương ' + chapterNum,
          words: currWords,
          content: currChunk.trim()
        });
        chapterNum++;
        currChunk = s;
        currWords = wordsInS;
        currTarget = targetWords + Math.floor(Math.random() * 301) - 150;
      } else {
        currChunk += (currChunk ? '\n\n' : '') + s;
        currWords += wordsInS;
      }
    }

    if (currChunk.trim()) {
      if (currWords < 350 && chapters.length > 0) {
        const last = chapters[chapters.length - 1];
        last.content += '\n\n' + currChunk.trim();
        last.words += currWords;
      } else {
        chapters.push({
          number: chapterNum,
          title: 'Chương ' + chapterNum,
          words: currWords,
          content: currChunk.trim()
        });
      }
    }

    let totalWords = 0;
    chapters.forEach(function(c) { totalWords += c.words; });
    return {
      total_chapters: chapters.length,
      total_words: totalWords,
      target_words: targetWords,
      chapters: chapters
    };
  }

  let currentSplitChapters = [];

  // ==========================================
  // QUẢN LÝ LỊCH SỬ TÁCH CHƯƠNG (LOCALSTORAGE)
  // ==========================================
  function getSplitterHistory() {
    try {
      const raw = localStorage.getItem(SPLITTER_HISTORY_KEY);
      return raw ? JSON.parse(raw) : [];
    } catch(e) {
      console.warn('Lỗi đọc lịch sử tách chương:', e);
      return [];
    }
  }

  function saveSplitterHistoryList(list) {
    try {
      localStorage.setItem(SPLITTER_HISTORY_KEY, JSON.stringify(list));
    } catch(e) {
      console.warn('Lỗi lưu lịch sử tách chương:', e);
    }
  }

  function addSplitterHistory(item) {
    const list = getSplitterHistory();
    // Đưa bản ghi mới lên đầu danh sách, giữ tối đa 40 bản ghi
    list.unshift(item);
    if (list.length > 40) {
      list.length = 40;
    }
    saveSplitterHistoryList(list);
    renderSplitterHistoryTable();

    // Đồng bộ tức thời lên cơ sở dữ liệu để đồng bộ sang điện thoại và các thiết bị khác
    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_save_splitter_history',
        session_key: item.id,
        title: item.title,
        total_chapters: item.total_chapters,
        total_words: item.total_words,
        avg_words: item.avg_words,
        target_words: item.target_words,
        chapters: JSON.stringify(item.chapters || []),
        nonce: muopConfig.nonce
      }
    });
  }

  // Tải và đồng bộ lịch sử tách chương từ cơ sở dữ liệu (Database là nguồn chuẩn duy nhất, truyện đã xóa sẽ mất vĩnh viễn trên mọi thiết bị)
  function syncSplitterHistoryFromDB() {
    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_get_splitter_history',
        nonce: muopConfig.nonce
      },
      success: function(res) {
        if (res && res.success && res.data && Array.isArray(res.data.list)) {
          // Luôn đồng bộ dữ liệu từ server về local để đảm bảo truyện đã xóa trên máy khác/điện thoại sẽ mất vĩnh viễn
          saveSplitterHistoryList(res.data.list);
          renderSplitterHistoryTable();
        }
      }
    });
  }
  window.syncSplitterHistoryFromDB = syncSplitterHistoryFromDB;

  function renderSplitterHistoryTable() {
    const list = getSplitterHistory();
    const $tbody = $('#splitterHistoryListBody');
    const $empty = $('#splitterHistoryEmpty');
    const $tableWrapper = $('#tableSplitterHistory').closest('.table-responsive');

    if (!list || !list.length) {
      $tbody.empty();
      $tableWrapper.hide();
      $empty.show();
      return;
    }

    $empty.hide();
    $tableWrapper.show();

    let html = '';
    list.forEach(function(item, idx) {
      let icon = 'fa-file-lines';
      let iconColor = 'var(--primary-green)';
      const t = (item.title || '').toLowerCase();
      if (t.endsWith('.docx') || t.endsWith('.doc')) {
        icon = 'fa-file-word';
        iconColor = '#2563eb';
      } else if (t.endsWith('.pdf')) {
        icon = 'fa-file-pdf';
        iconColor = '#dc2626';
      }

      html += '<tr data-history-id="' + item.id + '">';
      html += '  <td style="text-align: center; font-weight: 600; color: #64748b;">' + (idx + 1) + '</td>';
      html += '  <td style="min-width: 220px; max-width: 340px;">';
      html += '    <div style="display: flex; align-items: flex-start; gap: 8px; font-weight: 600; color: var(--text-color);">';
      html += '      <i class="fa-solid ' + icon + '" style="color: ' + iconColor + '; font-size: 15px; margin-top: 2px; flex-shrink: 0;"></i>';
      html += '      <span class="splitter-history-filename" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; word-break: break-word; line-height: 1.45;" title="' + $('<div>').text(item.title).html() + '">' + $('<div>').text(item.title).html() + '</span>';
      html += '    </div>';
      html += '  </td>';
      html += '  <td style="text-align: center;"><span class="badge badge-green" style="font-weight: 700; font-size: 11.5px;">' + (item.total_chapters || 0) + ' chương</span></td>';
      html += '  <td style="text-align: center; font-weight: 700; color: #0284c7;">' + Number(item.total_words || 0).toLocaleString() + '</td>';
      html += '  <td style="text-align: center; font-weight: 700; color: #d97706;">' + Number(item.avg_words || 0).toLocaleString() + '</td>';
      html += '  <td style="text-align: center; font-size: 12px; color: var(--text-muted);"><i class="fa-regular fa-clock" style="margin-right: 4px;"></i>' + (item.created_at || '') + '</td>';
      html += '  <td style="text-align: center;">';
      html += '    <div style="display: inline-flex; gap: 6px; align-items: center;">';
      html += '      <button type="button" class="btn btn-secondary btn-xs btn-review-history-split" data-id="' + item.id + '" title="Xem lại các chương đã tách"><i class="fa-solid fa-eye"></i> Xem lại</button>';
      html += '      <button type="button" class="btn btn-primary btn-xs btn-download-history-split" data-id="' + item.id + '" title="Tải toàn bộ file .txt về máy"><i class="fa-solid fa-download"></i> Tải về</button>';
      html += '      <button type="button" class="btn btn-danger btn-xs btn-delete-history-split" data-id="' + item.id + '" title="Xóa khỏi lịch sử" style="padding: 4px 8px;"><i class="fa-solid fa-trash-can"></i></button>';
      html += '    </div>';
      html += '  </td>';
      html += '</tr>';
    });

    $tbody.html(html);
  }

  // Làm mới form để sẵn sàng tách nội dung mới
  function resetSplitterForm() {
    $('#formChapterSplitter')[0].reset();
    $('#splitterFileInput').val('');
    $('#splitterFileNameDisplay').html('Kéo thả file truyện hoặc bấm vào đây để chọn file');
    $('#splitterRawText').val('');
    $('#splitterResultWrapper').hide();
    currentSplitChapters = [];
  }

  // Khởi tạo hiển thị kết quả tách chương
  function renderSplitterResults(resData, saveToHistory) {
    currentSplitChapters = resData.chapters || [];
    $('#resTotalChapters').text(resData.total_chapters || currentSplitChapters.length);
    $('#resTotalWords').text(Number(resData.total_words || 0).toLocaleString());
    const avg = currentSplitChapters.length ? Math.round((resData.total_words || 0) / currentSplitChapters.length) : 0;
    $('#resAvgWords').text(avg.toLocaleString());

    // Render danh sách thẻ chương
    const startNum = Math.max(1, parseInt($('#splitterStartChapterNum').val(), 10) || 1);
    let html = '';
    currentSplitChapters.forEach(function(chap, idx) {
      const chapNum = startNum + idx;
      const chapTitle = chap.title || ('Chương ' + chapNum);
      html += '<div class="split-chapter-card" data-index="' + idx + '" style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 16px 20px; box-shadow: var(--shadow-sm);">';
      html += '  <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; flex-wrap: wrap; gap: 10px;">';
      html += '    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; flex: 1; min-width: 240px;">';
      html += '      <span class="split-chap-num-badge" style="background: var(--pastel-green); color: var(--primary-green); font-weight: 800; font-size: 13px; padding: 4px 10px; border-radius: var(--radius-sm); white-space: nowrap;"><i class="fa-solid fa-bookmark"></i> Chương <span class="split-chap-num-text">' + chapNum + '</span></span>';
      html += '      <input type="text" class="form-input split-chap-title-input" data-index="' + idx + '" value="' + $('<div>').text(chapTitle).html() + '" placeholder="Tên chương..." style="height: 32px; font-size: 13px; padding: 4px 10px; max-width: 260px; flex: 1;" />';
      html += '      <span style="font-size: 12.5px; color: var(--text-muted); white-space: nowrap;"><i class="fa-solid fa-font"></i> <strong>' + Number(chap.words).toLocaleString() + '</strong> từ</span>';
      html += '      <span class="split-chap-sensitive-badge" data-index="' + idx + '" style="display: none; font-size: 12px; font-weight: 700; padding: 3px 8px; border-radius: 999px; background: #fef2f2; color: #dc2626; border: 1px solid #fecaca;"></span>';
      html += '    </div>';
      html += '    <div style="display: flex; gap: 6px; flex-wrap: wrap;">';
      html += '      <button type="button" class="btn btn-secondary btn-xs btn-fix-split-chap-sensitive" data-index="' + idx + '" style="display: none; background: #fff7ed; color: #c2410c; border-color: #fed7aa;"><i class="fa-solid fa-wand-magic-sparkles"></i> Sửa nhạy cảm</button>';
      html += '      <button type="button" class="btn btn-primary btn-xs btn-publish-split-chap" data-index="' + idx + '" style="background: #16a34a; border-color: #16a34a;"><i class="fa-solid fa-plus"></i> Đăng chương này</button>';
      html += '      <button type="button" class="btn btn-secondary btn-xs btn-copy-split-chap" data-index="' + idx + '"><i class="fa-solid fa-copy"></i> Sao chép</button>';
      html += '      <button type="button" class="btn btn-secondary btn-xs btn-download-split-chap" data-index="' + idx + '"><i class="fa-solid fa-download"></i> .txt</button>';
      html += '    </div>';
      html += '  </div>';
      html += '  <textarea class="form-input split-chap-textarea" data-index="' + idx + '" rows="5" style="width: 100%; font-size: 13px; line-height: 1.6; background: #f8fafc; font-family: inherit; resize: vertical;">' + $('<div>').text(chap.content).html() + '</textarea>';
      html += '</div>';
    });

    $('#splitterChaptersList').html(html);
    if (window.MuopSplitterPublisher && typeof window.MuopSplitterPublisher.onChaptersRendered === 'function') {
      window.MuopSplitterPublisher.onChaptersRendered();
    }
    $('#splitterResultWrapper').slideDown(300);
    $('html, body').animate({ scrollTop: $('#splitterResultWrapper').offset().top - 80 }, 400);

    // Lưu vào lịch sử nếu đây là phiên vừa tách mới
    if (saveToHistory !== false) {
      const now = new Date();
      const dateStr = now.toLocaleDateString('vi-VN', { day: '2-digit', month: '2-digit', year: 'numeric' }) + ' ' + now.toLocaleTimeString('vi-VN', { hour: '2-digit', minute: '2-digit' });
      const itemTitle = resData.file_name || (resData.chapters && resData.chapters[0] ? resData.chapters[0].title : 'Truyện tách ' + dateStr);

      addSplitterHistory({
        id: 'split_' + Date.now(),
        title: itemTitle,
        total_chapters: resData.total_chapters || currentSplitChapters.length,
        total_words: resData.total_words || 0,
        avg_words: avg,
        target_words: resData.target_words || 2500,
        created_at: dateStr,
        chapters: currentSplitChapters
      });
      muopAlert('Đã tách thành công ' + currentSplitChapters.length + ' chương và lưu vào lịch sử!', 'success');
    }
  }

  function executeSplitAjax(formData, textForFallback, targetWords, fileObj) {
    const $btn = $('#btnSubmitSplit');
    const originalText = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang phân tích và tách chương...');

    function doFallback() {
      if (textForFallback && textForFallback.trim()) {
        const fallbackRes = clientSideSplitStory(textForFallback, targetWords);
        if (fallbackRes && fallbackRes.chapters && fallbackRes.chapters.length) {
          fallbackRes.file_name = fileObj ? fileObj.name : 'Nội dung dán trực tiếp';
          renderSplitterResults(fallbackRes, true);
          return true;
        }
      }
      return false;
    }

    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'text',
      success: function(rawRes) {
        $btn.prop('disabled', false).html(originalText);
        let res = null;
        try {
          if (typeof rawRes === 'object') {
            res = rawRes;
          } else {
            const start = rawRes.indexOf('{');
            const end = rawRes.lastIndexOf('}');
            if (start !== -1 && end !== -1) {
              res = JSON.parse(rawRes.substring(start, end + 1));
            }
          }
        } catch(e) {
          console.warn('JSON parse error from server response:', e);
        }

        if (res && res.success && res.data) {
          if (!res.data.file_name && fileObj) {
            res.data.file_name = fileObj.name;
          }
          renderSplitterResults(res.data, true);
        } else if (res && !res.success && res.data && res.data.message) {
          if (!doFallback()) {
            muopAlert(res.data.message, 'error');
          }
        } else {
          if (!doFallback()) {
            muopAlert('Không thể phân tích dữ liệu trả về từ máy chủ!', 'error');
          }
        }
      },
      error: function(xhr) {
        $btn.prop('disabled', false).html(originalText);
        let res = null;
        try {
          const raw = xhr.responseText || '';
          const start = raw.indexOf('{');
          const end = raw.lastIndexOf('}');
          if (start !== -1 && end !== -1) {
            res = JSON.parse(raw.substring(start, end + 1));
          }
        } catch(e) {}

        if (res && res.success && res.data) {
          if (!res.data.file_name && fileObj) {
            res.data.file_name = fileObj.name;
          }
          renderSplitterResults(res.data, true);
          return;
        }

        if (!doFallback()) {
          muopAlert('Lỗi kết nối máy chủ khi xử lý file!', 'error');
        }
      }
    });
  }

  // Submit form tách truyện
  $('#formChapterSplitter').on('submit', function(e) {
    e.preventDefault();
    const fileInput = document.getElementById('splitterFileInput');
    let rawText = $('#splitterRawText').val().trim();
    const targetWords = parseInt($('#splitterTargetWords').val()) || 2500;
    const file = (fileInput.files && fileInput.files[0]) ? fileInput.files[0] : null;

    if (!file && !rawText) {
      muopAlert('Vui lòng chọn 1 file (.docx, .doc, .txt, .pdf) hoặc dán nội dung văn bản vào khung!', 'warning');
      return;
    }

    // Nếu chọn file .txt, đọc trực tiếp bằng FileReader để gửi nội dung
    if (file && (file.name.toLowerCase().endsWith('.txt') || file.type === 'text/plain')) {
      const reader = new FileReader();
      reader.onload = function(evt) {
        const fileContent = evt.target.result;
        const textToUse = rawText ? (fileContent + "\n\n" + rawText) : fileContent;
        const formData = new FormData();
        formData.append('action', 'muop_admin_action');
        formData.append('sub_action', 'split_story_file');
        formData.append('nonce', muopConfig.nonce);
        formData.append('target_words', targetWords);
        formData.append('raw_text', textToUse);
        formData.append('story_file', file);

        executeSplitAjax(formData, textToUse, targetWords, file);
      };
      reader.onerror = function() {
        const formData = new FormData();
        formData.append('action', 'muop_admin_action');
        formData.append('sub_action', 'split_story_file');
        formData.append('nonce', muopConfig.nonce);
        formData.append('target_words', targetWords);
        formData.append('story_file', file);
        if (rawText) formData.append('raw_text', rawText);
        executeSplitAjax(formData, rawText, targetWords, file);
      };
      reader.readAsText(file, 'UTF-8');
      return;
    }

    // Các định dạng file khác (.docx, .doc, .pdf)
    const formData = new FormData();
    formData.append('action', 'muop_admin_action');
    formData.append('sub_action', 'split_story_file');
    formData.append('nonce', muopConfig.nonce);
    formData.append('target_words', targetWords);
    if (file) {
      formData.append('story_file', file);
    }
    if (rawText) {
      formData.append('raw_text', rawText);
    }

    executeSplitAjax(formData, rawText, targetWords, file);
  });

  // Nút Tách Nội Dung Mới / Làm mới workspace
  $('#btnResetSplitterWorkspace').on('click', function(e) {
    e.preventDefault();
    resetSplitterForm();
    $('html, body').animate({ scrollTop: $('#admTabSplitter').offset().top - 80 }, 300);
    muopAlert('Đã làm mới form, sẵn sàng để bạn tải file hoặc dán nội dung mới!', 'info');
  });

  // Xem lại phiên tách từ lịch sử
  $(document).on('click', '.btn-review-history-split', function() {
    const id = $(this).data('id');
    const list = getSplitterHistory();
    const item = list.find(function(it) { return it.id === id; });
    if (!item || !item.chapters) {
      muopAlert('Không tìm thấy dữ liệu của phiên tách này!', 'warning');
      return;
    }
    renderSplitterResults(item, false);
    muopAlert('Đang xem lại kết quả: "' + item.title + '" (' + item.created_at + ')', 'info');
  });

  // Tải file .txt gộp từ lịch sử
  $(document).on('click', '.btn-download-history-split', function() {
    const id = $(this).data('id');
    const list = getSplitterHistory();
    const item = list.find(function(it) { return it.id === id; });
    if (!item || !item.chapters || !item.chapters.length) {
      muopAlert('Phiên tách này không có chương nào để tải về!', 'warning');
      return;
    }

    let allText = '';
    item.chapters.forEach(function(ch) {
      allText += '=== ' + ch.title + ' === (' + ch.words + " từ)\n\n" + ch.content + "\n\n\n";
    });

    const blob = new Blob([allText], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    const cleanName = (item.title || 'Truyen_Tach').replace(/[^\w\d\-_.]+/gi, '_');
    a.download = cleanName.endsWith('.txt') ? cleanName : (cleanName + '.txt');
    if (document.body) {
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
    }
    URL.revokeObjectURL(url);
  });

  // Xóa 1 phiên trong lịch sử
  $(document).on('click', '.btn-delete-history-split', function() {
    const id = $(this).data('id');
    muopConfirm('Bạn có chắc chắn muốn xóa phiên tách này khỏi lịch sử không?', function() {
      let list = getSplitterHistory();
      list = list.filter(function(it) { return it.id !== id; });
      saveSplitterHistoryList(list);
      renderSplitterHistoryTable();
      // Đồng bộ xóa trên Database
      $.ajax({
        url: muopConfig.ajaxUrl,
        type: 'POST',
        data: {
          action: 'muop_delete_splitter_history',
          id: id,
          nonce: muopConfig.nonce
        }
      });
      muopAlert('Đã xóa phiên tách khỏi lịch sử!', 'success');
    }, null, { isDanger: true, confirmText: 'Xóa' });
  });

  // Xóa toàn bộ lịch sử tách chương
  $('#btnClearSplitterHistory').on('click', function(e) {
    e.preventDefault();
    muopConfirm('Bạn có chắc chắn muốn xóa sạch toàn bộ lịch sử tách chương không? Hành động này không thể hoàn tác.', function() {
      try {
        localStorage.removeItem(SPLITTER_HISTORY_KEY);
      } catch(e) {}
      renderSplitterHistoryTable();
      // Đồng bộ xóa sạch trên Database
      $.ajax({
        url: muopConfig.ajaxUrl,
        type: 'POST',
        data: {
          action: 'muop_delete_splitter_history',
          clear_all: '1',
          nonce: muopConfig.nonce
        }
      });
      muopAlert('Đã xóa sạch toàn bộ lịch sử tách chương!', 'success');
    }, null, { isDanger: true, confirmText: 'Xóa Tất Cả' });
  });

  // Copy 1 chương riêng lẻ (lấy nội dung mới nhất sau khi đã chỉnh sửa nếu có)
  $(document).on('click', '.btn-copy-split-chap', function() {
    const idx = $(this).data('index');
    const chap = currentSplitChapters[idx];
    if (!chap) return;
    const $card = $(this).closest('.split-chapter-card');
    const liveContent = $card.find('.split-chap-textarea').val();
    const liveTitle = $card.find('.split-chap-title-input').val();
    const textToCopy = (typeof liveContent === 'string' && liveContent.length) ? liveContent : chap.content;
    const titleLabel = (liveTitle && liveTitle.trim()) ? liveTitle.trim() : (chap.title || ('Chương ' + chap.number));
    navigator.clipboard.writeText(textToCopy).then(function() {
      muopAlert('Đã sao chép nội dung ' + titleLabel + ' vào bộ nhớ tạm!', 'success');
    });
  });

  // Tải về 1 chương riêng lẻ dạng .txt
  $(document).on('click', '.btn-download-split-chap', function() {
    const idx = $(this).data('index');
    const chap = currentSplitChapters[idx];
    if (!chap) return;
    const $card = $(this).closest('.split-chapter-card');
    const liveContent = $card.find('.split-chap-textarea').val();
    const liveTitle = $card.find('.split-chap-title-input').val();
    const textToSave = (typeof liveContent === 'string' && liveContent.length) ? liveContent : chap.content;
    const titleToSave = (liveTitle && liveTitle.trim()) ? liveTitle.trim() : (chap.title || ('Chuong_' + chap.number));
    const blob = new Blob([titleToSave + "\n\n" + textToSave], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = titleToSave.replace(/\s+/g, '_') + '.txt';
    if (document.body) {
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
    }
    URL.revokeObjectURL(url);
  });

  // Sao chép toàn bộ các chương
  $('#btnCopyAllChapters').on('click', function() {
    if (!currentSplitChapters.length) return;
    let allText = '';
    currentSplitChapters.forEach(function(ch) {
      allText += '=== ' + ch.title + ' === (' + ch.words + " từ)\n\n" + ch.content + "\n\n\n";
    });
    navigator.clipboard.writeText(allText).then(function() {
      muopAlert('Đã sao chép toàn bộ ' + currentSplitChapters.length + ' chương vào bộ nhớ tạm!', 'success');
    });
  });

  // Tải về toàn bộ các chương gộp chung file .txt
  $('#btnDownloadAllChapters').on('click', function() {
    if (!currentSplitChapters.length) return;
    let allText = '';
    currentSplitChapters.forEach(function(ch) {
      allText += '=== ' + ch.title + " ===\n\n" + ch.content + "\n\n\n";
    });
    const blob = new Blob([allText], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'Toan_Bo_Chuong_Da_Tach.txt';
    if (document.body) {
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
    }
    URL.revokeObjectURL(url);
  });

  // Tự động reset form trống khi tải/reload trang, đồng thời tải bảng lịch sử
  resetSplitterForm();
  renderSplitterHistoryTable();
  syncSplitterHistoryFromDB();

  // =========================================================================
  // CÔNG CỤ LẤY TRUYỆN TỰ ĐỘNG TỪ VIVUTRUYEN.NET (ADMIN CONTROLLER)
  // =========================================================================
  // =========================================================================
  // QUẢN LÝ KHÁCH ĐỌC TRUYỆN THEO NGÀY (VISITOR READING LOGS)
  // =========================================================================
  let visitorLogsCurrentPage = 1;
  let visitorLogsSearchTimer = null;

  function escapeVisitorHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function loadVisitorLogs(page) {
    page = page || 1;
    visitorLogsCurrentPage = page;
    const activeQuickBtn = $('.btn-quick-visitor-date.active').data('date');
    let selectedDate = $('#inputVisitorDate').val() || '';
    if (activeQuickBtn === 'all' && !selectedDate) {
      selectedDate = 'all';
    }
    const searchVal = $('#inputVisitorSearch').val() || '';
    const userType = $('#selectVisitorUserType').val() || 'all';

    const $tbody = $('#visitorLogsListBody');
    const $empty = $('#visitorLogsEmpty');
    const $info = $('#visitorLogsPaginationInfo');
    const $btns = $('#visitorLogsPaginationBtns');

    $tbody.html('<tr><td colspan="8" style="text-align: center; padding: 30px; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin" style="font-size: 20px; margin-bottom: 8px; display: block; color: var(--primary-green);"></i>Đang tải danh sách khách đọc truyện...</td></tr>');
    $empty.hide();

    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_get_visitor_read_logs',
        date: selectedDate || 'all',
        search: searchVal,
        user_type: userType,
        page: page,
        per_page: 25,
        nonce: muopConfig.nonce
      },
      success: function(res) {
        if (!res || !res.success || !res.data) {
          $tbody.html('<tr><td colspan="8" style="text-align: center; padding: 25px; color: #dc2626;"><i class="fa-solid fa-circle-exclamation"></i> Có lỗi khi tải dữ liệu! Vui lòng thử lại.</td></tr>');
          return;
        }

        const data = res.data;
        const summary = data.summary || {};
        const logs = data.logs || [];
        const pag = data.pagination || {};

        // 1. Cập nhật các thẻ KPI tổng quan
        $('#statVisitorUniqueReaders').text(Number(summary.total_unique_readers || 0).toLocaleString());
        $('#statVisitorTotalReads').text(Number(summary.total_chapter_reads || summary.chapter_reads || 0).toLocaleString());
        $('#statVisitorGuests').text(Number(summary.guest_readers || 0).toLocaleString());
        $('#statVisitorMembers').text(Number(summary.member_readers || 0).toLocaleString());
        if (summary.date_formatted) {
          $('#statVisitorDateLabel').html('<i class="fa-regular fa-calendar-check"></i> Ngày: ' + escapeVisitorHtml(summary.date_formatted));
        }

        // Cập nhật badge ở menu sidebar
        if (summary.today_unique_readers !== undefined) {
          $('#badgeTodayReaders').text(summary.today_unique_readers > 0 ? (summary.today_unique_readers + ' hôm nay') : 'Hôm nay');
        }

        // 2. Render danh sách nhật ký
        if (!logs.length) {
          $tbody.empty();
          $empty.show();
          $info.text('Hiển thị 0 / 0 lượt đọc');
          $btns.empty();
          return;
        }

        $empty.hide();
        let rowsHtml = '';
        const offset = ((pag.current_page || 1) - 1) * (pag.per_page || 25);

        logs.forEach(function(row, idx) {
          const stt = offset + idx + 1;
          const isGuest = row.is_guest;
          const userBadge = isGuest 
            ? '<span class="badge" style="background: #f1f5f9; color: #64748b; font-size: 11px; padding: 2px 7px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-user-secret"></i> Vãng lai</span>' 
            : '<span class="badge" style="background: #ede9fe; color: #7c3aed; font-size: 11px; padding: 2px 7px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-user-check"></i> ' + escapeVisitorHtml(row.user_name || 'Thành viên') + '</span>';

          let devIcon = '<i class="fa-solid fa-desktop" title="Máy tính"></i> Desktop';
          if (row.device_type === 'Mobile') {
            devIcon = '<i class="fa-solid fa-mobile-screen-button" style="color: #0284c7;" title="Điện thoại"></i> Mobile';
          } else if (row.device_type === 'Tablet') {
            devIcon = '<i class="fa-solid fa-tablet-screen-button" style="color: #10b981;" title="Máy tính bảng"></i> Tablet';
          }

          const isStoryOnly = (!row.chapter_id || row.chapter_id == 0 || row.chapter_num == 0);
          const chapNumBadge = isStoryOnly 
            ? '<span class="badge" style="background: #fef3c7; color: #b45309; font-weight: 700; font-size: 11.5px; padding: 3px 8px; border-radius: 4px;"><i class="fa-solid fa-circle-info"></i> Giới thiệu truyện</span>' 
            : '<span class="badge" style="background: #e0f2fe; color: #0369a1; font-weight: 700; font-size: 11.5px; padding: 3px 8px; border-radius: 4px;">Chương ' + (row.chapter_num || 1) + '</span>';

          const readUrl = isStoryOnly ? (row.story_url || '#') : (row.chapter_url || row.story_url || '#');
          const readTitle = isStoryOnly ? 'Xem trang truyện' : escapeVisitorHtml(row.chapter_title);
          const actionBtnText = isStoryOnly ? '<i class="fa-solid fa-arrow-up-right-from-square"></i> Xem truyện' : '<i class="fa-solid fa-arrow-up-right-from-square"></i> Xem';

          rowsHtml += '<tr>' +
            '<td style="text-align: center; color: var(--text-muted); font-size: 12px;">' + stt + '</td>' +
            '<td style="text-align: center; white-space: nowrap; font-size: 12px;">' +
              '<div style="font-weight: 700; color: var(--text-color);">' + escapeVisitorHtml(row.time_only || '') + '</div>' +
              '<div style="font-size: 11px; color: var(--text-muted);">' + escapeVisitorHtml(row.time_ago || '') + '</div>' +
            '</td>' +
            '<td>' +
              '<span class="badge btn-filter-visitor-ip" data-ip="' + escapeVisitorHtml(row.ip_address) + '" style="cursor: pointer; background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; font-family: monospace; font-size: 12px; padding: 3px 7px; border-radius: 4px;" title="Bấm để lọc IP này">' +
                '<i class="fa-solid fa-network-wired" style="color: #64748b; margin-right: 4px;"></i>' + escapeVisitorHtml(row.ip_address) +
              '</span>' +
            '</td>' +
            '<td style="text-align: center; font-size: 12px; color: var(--text-muted); white-space: nowrap;">' + devIcon + '</td>' +
            '<td>' + userBadge + '</td>' +
            '<td>' +
              '<a href="' + escapeVisitorHtml(row.story_url) + '" target="_blank" style="font-weight: 600; color: var(--text-color); text-decoration: none; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;" title="' + escapeVisitorHtml(row.story_title) + '">' +
                '<i class="fa-solid fa-book" style="color: var(--primary-green); margin-right: 4px;"></i>' + escapeVisitorHtml(row.story_title || ('Truyện #' + row.story_id)) +
              '</a>' +
            '</td>' +
            '<td style="text-align: center;">' +
              '<a href="' + escapeVisitorHtml(readUrl) + '" target="_blank" style="text-decoration: none;" title="' + escapeVisitorHtml(readTitle) + '">' +
                chapNumBadge +
              '</a>' +
            '</td>' +
            '<td style="text-align: center; white-space: nowrap;">' +
              '<a href="' + escapeVisitorHtml(readUrl) + '" target="_blank" class="btn btn-outline btn-xs" style="padding: 2px 8px; font-size: 11.5px;" title="' + escapeVisitorHtml(readTitle) + '">' +
                actionBtnText +
              '</a>' +
            '</td>' +
          '</tr>';
        });

        $tbody.html(rowsHtml);

        // 3. Render phân trang
        const totalLogs = pag.total_logs || logs.length;
        const totalPages = pag.total_pages || 1;
        const curPage = pag.current_page || 1;
        const startItem = offset + 1;
        const endItem = Math.min(offset + logs.length, totalLogs);

        $info.text('Hiển thị ' + startItem + ' - ' + endItem + ' trên tổng số ' + totalLogs.toLocaleString() + ' lượt đọc');

        let btnsHtml = '';
        if (totalPages > 1) {
          btnsHtml += '<button type="button" class="btn btn-outline btn-xs btn-visitor-page" data-page="' + (curPage - 1) + '" ' + (curPage <= 1 ? 'disabled style="opacity: 0.5;"' : '') + '><i class="fa-solid fa-chevron-left"></i> Trước</button>';

          let startPage = Math.max(1, curPage - 2);
          let endPage = Math.min(totalPages, curPage + 2);
          if (startPage > 1) {
            btnsHtml += '<button type="button" class="btn btn-outline btn-xs btn-visitor-page" data-page="1">1</button>';
            if (startPage > 2) btnsHtml += '<span style="padding: 0 4px; color: var(--text-muted);">...</span>';
          }
          for (let p = startPage; p <= endPage; p++) {
            const isAct = (p === curPage);
            btnsHtml += '<button type="button" class="btn ' + (isAct ? 'btn-primary' : 'btn-outline') + ' btn-xs btn-visitor-page" data-page="' + p + '" ' + (isAct ? 'style="font-weight: 700;"' : '') + '>' + p + '</button>';
          }
          if (endPage < totalPages) {
            if (endPage < totalPages - 1) btnsHtml += '<span style="padding: 0 4px; color: var(--text-muted);">...</span>';
            btnsHtml += '<button type="button" class="btn btn-outline btn-xs btn-visitor-page" data-page="' + totalPages + '">' + totalPages + '</button>';
          }

          btnsHtml += '<button type="button" class="btn btn-outline btn-xs btn-visitor-page" data-page="' + (curPage + 1) + '" ' + (curPage >= totalPages ? 'disabled style="opacity: 0.5;"' : '') + '>Sau <i class="fa-solid fa-chevron-right"></i></button>';
        }
        $btns.html(btnsHtml);
      },
      error: function() {
        $tbody.html('<tr><td colspan="8" style="text-align: center; padding: 25px; color: #dc2626;"><i class="fa-solid fa-triangle-exclamation"></i> Không thể kết nối máy chủ! Vui lòng thử lại.</td></tr>');
      }
    });
  }

  // Đổi ngày trong input date
  $('#inputVisitorDate').on('change', function() {
    const val = $(this).val();
    $('.btn-quick-visitor-date').each(function() {
      if ($(this).data('date') === val) {
        $(this).addClass('active');
      } else {
        $(this).removeClass('active');
      }
    });
    loadVisitorLogs(1);
  });

  // Nút chọn ngày nhanh (Tất cả, Hôm nay, Hôm qua, Hôm kia)
  $(document).on('click', '.btn-quick-visitor-date', function() {
    $('.btn-quick-visitor-date').removeClass('active');
    $(this).addClass('active');
    const d = $(this).data('date');
    if (d === 'all') {
      $('#inputVisitorDate').val('');
      loadVisitorLogs(1);
    } else if (d) {
      $('#inputVisitorDate').val(d);
      loadVisitorLogs(1);
    }
  });

  // Tìm kiếm theo từ khóa (debounced 350ms)
  $('#inputVisitorSearch').on('input', function() {
    clearTimeout(visitorLogsSearchTimer);
    visitorLogsSearchTimer = setTimeout(function() {
      loadVisitorLogs(1);
    }, 350);
  });

  // Lọc theo đối tượng (Tất cả, Khách, Thành viên)
  $('#selectVisitorUserType').on('change', function() {
    loadVisitorLogs(1);
  });

  // Nút Làm mới
  $('#btnRefreshVisitorLogs').on('click', function() {
    loadVisitorLogs(visitorLogsCurrentPage);
  });

  // Phân trang
  $(document).on('click', '.btn-visitor-page', function() {
    const p = parseInt($(this).data('page'), 10);
    if (p && !$(this).prop('disabled')) {
      loadVisitorLogs(p);
    }
  });

  // Bấm vào badge IP để lọc luôn IP đó
  $(document).on('click', '.btn-filter-visitor-ip', function() {
    const ip = $(this).data('ip');
    if (ip) {
      $('#inputVisitorSearch').val(ip);
      loadVisitorLogs(1);
    }
  });

  // =========================================================================
  // QUẢN LÝ LƯỢT NGHE AUDIO (AUDIO LOGS - HÌNH 4 MỚI)
  // =========================================================================
  let audioLogsCurrentPage = 1;
  let audioLogsSearchTimer = null;
  let activeAudioPlayer = null;

  function loadAudioLogs(page) {
    page = page || 1;
    audioLogsCurrentPage = page;
    const activeQuickBtn = $('.btn-quick-audio-date.active').data('date');
    let selectedDate = $('#inputAudioDate').val() || '';
    if (activeQuickBtn === 'all' && !selectedDate) {
      selectedDate = 'all';
    }
    const searchVal = $('#inputAudioSearch').val() || '';

    const $tbody = $('#audioLogsListBody');
    const $storyBody = $('#audioStoryStatsListBody');
    const $empty = $('#audioLogsEmpty');
    const $info = $('#audioLogsPaginationInfo');
    const $btns = $('#audioLogsPaginationBtns');

    $tbody.html('<tr><td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin" style="font-size: 20px; margin-bottom: 8px; display: block; color: #0891b2;"></i>Đang tải dữ liệu lượt nghe audio...</td></tr>');
    $empty.hide();

    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_get_audio_logs',
        date: selectedDate || 'all',
        search: searchVal,
        page: page,
        per_page: 25,
        nonce: muopConfig.nonce
      },
      success: function(res) {
        if (!res || !res.success || !res.data) {
          $tbody.html('<tr><td colspan="7" style="text-align: center; padding: 25px; color: #dc2626;"><i class="fa-solid fa-circle-exclamation"></i> Có lỗi khi tải dữ liệu audio! Vui lòng thử lại.</td></tr>');
          return;
        }

        const data = res.data;
        const summary = data.summary || {};
        const logs = data.logs || [];
        const storyStats = data.story_stats || [];
        const pag = data.pagination || {};

        // 1. Cập nhật các thẻ KPI
        $('#statAudioTotalListens').text(Number(summary.total_listens || 0).toLocaleString());
        $('#statAudioTodayListens').text(Number(summary.today_listens || 0).toLocaleString());
        $('#statAudioUniqueListeners').text(Number(summary.unique_listeners || 0).toLocaleString());
        $('#statAudioStoriesChapters').text((summary.stories_with_audio || 0) + ' truyện / ' + (summary.chapters_with_audio || 0) + ' chương');
        if (summary.date_formatted) {
          $('#statAudioDateLabel').html('<i class="fa-regular fa-calendar-check"></i> ' + escapeVisitorHtml(summary.date_formatted));
        }

        // Cập nhật badge trên sidebar
        if (summary.today_listens !== undefined) {
          $('#badgeTodayAudios').text(summary.today_listens > 0 ? (summary.today_listens + ' hôm nay') : 'Audio');
        }

        // 2. Render danh sách nhật ký nghe chi tiết
        if (!logs.length) {
          $tbody.empty();
          $empty.show();
          $info.text('Hiển thị 0 / 0 lượt nghe');
          $btns.empty();
        } else {
          $empty.hide();
          let rowsHtml = '';
          const offset = ((pag.current_page || 1) - 1) * (pag.per_page || 25);

          logs.forEach(function(row, idx) {
            const stt = offset + idx + 1;
            const isGuest = row.is_guest;
            const userBadge = isGuest 
              ? '<span class="badge" style="background: #f1f5f9; color: #64748b; font-size: 11px; padding: 2px 7px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-user-secret"></i> Vãng lai</span>' 
              : '<span class="badge" style="background: #ede9fe; color: #7c3aed; font-size: 11px; padding: 2px 7px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;"><i class="fa-solid fa-user-check"></i> ' + escapeVisitorHtml(row.user_name || 'Thành viên') + '</span>';

            let devIcon = '<i class="fa-solid fa-desktop" title="Máy tính"></i> Desktop';
            if (row.device_type === 'Mobile') {
              devIcon = '<i class="fa-solid fa-mobile-screen-button" style="color: #0284c7;" title="Điện thoại"></i> Mobile';
            } else if (row.device_type === 'Tablet') {
              devIcon = '<i class="fa-solid fa-tablet-screen-button" style="color: #10b981;" title="Máy tính bảng"></i> Tablet';
            }

            const chapBadge = '<span class="badge" style="background: #ecfeff; color: #0891b2; font-weight: 700; font-size: 11.5px; padding: 3px 8px; border-radius: 4px;"><i class="fa-solid fa-headphones"></i> Chương ' + (row.chapter_num || 1) + '</span>';

            let audioActionHtml = '';
            if (row.audio_url) {
              audioActionHtml = '<button type="button" class="btn btn-outline btn-xs btn-admin-play-audio" data-url="' + escapeVisitorHtml(row.audio_url) + '" data-title="' + escapeVisitorHtml(row.story_title + ' - Chương ' + row.chapter_num) + '" style="padding: 3px 9px; font-size: 11.5px; color: #0891b2; border-color: #0891b2;"><i class="fa-solid fa-play"></i> Nghe thử</button>';
            } else {
              audioActionHtml = '<a href="' + escapeVisitorHtml(row.chapter_url) + '" target="_blank" class="btn btn-outline btn-xs" style="padding: 2px 8px; font-size: 11.5px;"><i class="fa-solid fa-arrow-up-right-from-square"></i> Xem</a>';
            }

            rowsHtml += '<tr>' +
              '<td style="text-align: center; color: var(--text-muted); font-size: 12px;">' + stt + '</td>' +
              '<td style="text-align: center; white-space: nowrap; font-size: 12px;">' +
                '<div style="font-weight: 700; color: var(--text-color);">' + escapeVisitorHtml(row.time_only || '') + '</div>' +
                '<div style="font-size: 11px; color: var(--text-muted);">' + escapeVisitorHtml(row.time_ago || '') + '</div>' +
              '</td>' +
              '<td>' +
                '<div style="font-family: monospace; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 2px;">' +
                  '<i class="fa-solid fa-network-wired" style="color: #64748b; margin-right: 4px;"></i>' + escapeVisitorHtml(row.ip_address || '127.0.0.1') +
                '</div>' +
                '<div>' + userBadge + '</div>' +
              '</td>' +
              '<td style="text-align: center; font-size: 12px; color: var(--text-muted); white-space: nowrap;">' + devIcon + '</td>' +
              '<td>' +
                '<a href="' + escapeVisitorHtml(row.story_url) + '" target="_blank" style="font-weight: 600; color: var(--text-color); text-decoration: none; display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden;" title="' + escapeVisitorHtml(row.story_title) + '">' +
                  '<i class="fa-solid fa-book" style="color: #0891b2; margin-right: 4px;"></i>' + escapeVisitorHtml(row.story_title || ('Truyện #' + row.story_id)) +
                '</a>' +
              '</td>' +
              '<td style="text-align: center;">' +
                '<a href="' + escapeVisitorHtml(row.chapter_url) + '" target="_blank" style="text-decoration: none;" title="' + escapeVisitorHtml(row.chapter_title) + '">' +
                  chapBadge +
                '</a>' +
              '</td>' +
              '<td style="text-align: center; white-space: nowrap;">' + audioActionHtml + '</td>' +
            '</tr>';
          });
          $tbody.html(rowsHtml);

          // Phân trang
          const totalLogs = pag.total_logs || logs.length;
          const totalPages = pag.total_pages || 1;
          const curPage = pag.current_page || 1;
          const startItem = offset + 1;
          const endItem = Math.min(offset + logs.length, totalLogs);

          $info.text('Hiển thị ' + startItem + ' - ' + endItem + ' trên tổng số ' + totalLogs.toLocaleString() + ' lượt nghe');

          let btnsHtml = '';
          if (totalPages > 1) {
            btnsHtml += '<button type="button" class="btn btn-outline btn-xs btn-audio-page" data-page="' + (curPage - 1) + '" ' + (curPage <= 1 ? 'disabled style="opacity: 0.5;"' : '') + '><i class="fa-solid fa-chevron-left"></i> Trước</button>';

            let startPage = Math.max(1, curPage - 2);
            let endPage = Math.min(totalPages, curPage + 2);
            if (startPage > 1) {
              btnsHtml += '<button type="button" class="btn btn-outline btn-xs btn-audio-page" data-page="1">1</button>';
              if (startPage > 2) btnsHtml += '<span style="padding: 0 4px; color: var(--text-muted);">...</span>';
            }
            for (let p = startPage; p <= endPage; p++) {
              const isAct = (p === curPage);
              btnsHtml += '<button type="button" class="btn ' + (isAct ? 'btn-primary' : 'btn-outline') + ' btn-xs btn-audio-page" data-page="' + p + '" ' + (isAct ? 'style="font-weight: 700;"' : '') + '>' + p + '</button>';
            }
            if (endPage < totalPages) {
              if (endPage < totalPages - 1) btnsHtml += '<span style="padding: 0 4px; color: var(--text-muted);">...</span>';
              btnsHtml += '<button type="button" class="btn btn-outline btn-xs btn-audio-page" data-page="' + totalPages + '">' + totalPages + '</button>';
            }

            btnsHtml += '<button type="button" class="btn btn-outline btn-xs btn-audio-page" data-page="' + (curPage + 1) + '" ' + (curPage >= totalPages ? 'disabled style="opacity: 0.5;"' : '') + '>Sau <i class="fa-solid fa-chevron-right"></i></button>';
          }
          $btns.html(btnsHtml);
        }

        // 3. Render bảng thống kê theo từng bộ truyện
        if (!storyStats.length) {
          $storyBody.html('<tr><td colspan="6" style="text-align: center; padding: 25px; color: var(--text-muted);">Chưa có thống kê theo bộ truyện.</td></tr>');
        } else {
          let storiesHtml = '';
          storyStats.forEach(function(st, sidx) {
            storiesHtml += '<tr>' +
              '<td style="text-align: center; color: var(--text-muted); font-size: 12px;">' + (sidx + 1) + '</td>' +
              '<td>' +
                '<div style="font-weight: 700; color: var(--text-color);">' + escapeVisitorHtml(st.story_title) + '</div>' +
              '</td>' +
              '<td style="text-align: center;"><span class="badge" style="background: #e0f2fe; color: #0369a1; font-weight: 700;">' + (st.chapters_listened || 0) + ' chương</span></td>' +
              '<td style="text-align: center; font-weight: 800; color: #0891b2; font-size: 14px;">' + Number(st.total_listens || 0).toLocaleString() + '</td>' +
              '<td style="text-align: center; font-weight: 600; color: #9333ea;">' + Number(st.unique_listeners || 0).toLocaleString() + '</td>' +
              '<td style="text-align: center;">' +
                '<button type="button" class="btn btn-outline btn-xs btn-filter-audio-story" data-story="' + escapeVisitorHtml(st.story_title) + '" style="padding: 2px 8px; font-size: 11.5px;"><i class="fa-solid fa-filter"></i> Lọc lượt nghe</button>' +
              '</td>' +
            '</tr>';
          });
          $storyBody.html(storiesHtml);
        }
      },
      error: function() {
        $tbody.html('<tr><td colspan="7" style="text-align: center; padding: 25px; color: #dc2626;"><i class="fa-solid fa-triangle-exclamation"></i> Không thể kết nối máy chủ! Vui lòng thử lại.</td></tr>');
      }
    });
  }

  // Toggle giữa view Logs và view Stories
  $(document).on('click', '.btn-audio-view', function() {
    $('.btn-audio-view').removeClass('active').css({ background: '#fff', color: 'var(--text-muted)' });
    $(this).addClass('active').css({ background: 'var(--primary-green)', color: '#fff' });
    const view = $(this).data('view');
    if (view === 'stories') {
      $('#audioViewLogs').closest('.db-table-scroll-wrapper').hide();
      $('#audioViewLogs').hide();
      $('#audioLogsPaginationWrap').hide();
      $('#audioViewStories').closest('.db-table-scroll-wrapper').show();
      $('#audioViewStories').show();
      $('#audioViewStories').trigger('check-table-scroll');
    } else {
      $('#audioViewStories').closest('.db-table-scroll-wrapper').hide();
      $('#audioViewStories').hide();
      $('#audioViewLogs').closest('.db-table-scroll-wrapper').show();
      $('#audioViewLogs').show();
      $('#audioLogsPaginationWrap').show();
      $('#audioViewLogs').trigger('check-table-scroll');
    }
  });

  // Chọn ngày trong audio input
  $('#inputAudioDate').on('change', function() {
    const val = $(this).val();
    $('.btn-quick-audio-date').each(function() {
      if ($(this).data('date') === val) {
        $(this).addClass('active');
      } else {
        $(this).removeClass('active');
      }
    });
    loadAudioLogs(1);
  });

  // Chọn nút ngày nhanh audio
  $(document).on('click', '.btn-quick-audio-date', function() {
    $('.btn-quick-audio-date').removeClass('active');
    $(this).addClass('active');
    const d = $(this).data('date');
    if (d === 'all') {
      $('#inputAudioDate').val('');
      loadAudioLogs(1);
    } else if (d) {
      $('#inputAudioDate').val(d);
      loadAudioLogs(1);
    }
  });

  // Search input audio
  $('#inputAudioSearch').on('input', function() {
    clearTimeout(audioLogsSearchTimer);
    audioLogsSearchTimer = setTimeout(function() {
      loadAudioLogs(1);
    }, 350);
  });

  // Nút làm mới audio
  $('#btnRefreshAudioLogs').on('click', function() {
    loadAudioLogs(audioLogsCurrentPage);
  });

  // Nút Nén toàn bộ audio đã tải lên (Dùng Custom Modal Popup + Xử lý tuần tự tránh timeout)
  $('#btnCompressAllAudio').on('click', function(e) {
    e.preventDefault();
    const $btn = $(this);

    muopConfirm(
      'Hệ thống sẽ quét toàn bộ thư mục uploads và nén tất cả file audio xuống chuẩn nhẹ nhất (Mono 24kHz 36k, tiết kiệm 70-90% dung lượng, giữ nguyên chất lượng âm thanh rõ và mượt). Quá trình sẽ được nén từng file để đảm bảo an toàn tuyệt đối cho máy chủ. Bạn có muốn tiếp tục?',
      function() {
        startChunkedAudioCompression($btn);
      },
      null,
      {
        title: 'Xác Nhận Nén Toàn Bộ Audio',
        confirmText: 'Bắt đầu nén ngay',
        cancelText: 'Hủy bỏ'
      }
    );
  });

  function startChunkedAudioCompression($btn) {
    const origHtml = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang lấy danh sách audio...');

    const ajaxUrl = (typeof muopConfig !== 'undefined' && muopConfig.ajaxUrl) ? muopConfig.ajaxUrl : '/wp-admin/admin-ajax.php';
    const nonce = (typeof muopConfig !== 'undefined' && muopConfig.nonce) ? muopConfig.nonce : '';

    $.ajax({
      url: ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_admin_get_audio_compression_queue',
        nonce: nonce
      },
      success: function(res) {
        if (typeof res === 'string') { try { res = JSON.parse(res); } catch(e) {} }

        if (!res || !res.success) {
          $btn.prop('disabled', false).html(origHtml);
          const msg = (res && res.data && res.data.message) ? res.data.message : 'Không thể lấy danh sách audio!';
          muopAlert(msg, (res && res.data && res.data.ffmpeg_missing) ? 'info' : 'error');
          return;
        }

        const hasFfmpeg = !!(res.data && res.data.has_ffmpeg);
        const files = (res.data && res.data.files) ? res.data.files : [];
        if (!files.length) {
          $btn.prop('disabled', false).html(origHtml);
          muopAlert('Không tìm thấy file audio nào cần nén trên hệ thống!', 'info');
          return;
        }

        let currentIndex = 0;
        let compressedCount = 0;
        let totalSavedKb = 0;

        function processNext() {
          if (currentIndex >= files.length) {
            $btn.prop('disabled', false).html(origHtml);
            const savedMb = (totalSavedKb / 1024).toFixed(2);
            muopAlert(
              `✅ Hoàn tất nén audio!\n- Quét: ${files.length} file\n- Đã nén tối ưu: ${compressedCount} file\n- Tiết kiệm dung lượng: ${savedMb} MB\n- Cơ chế: ${hasFfmpeg ? 'FFmpeg Máy Chủ' : 'Web Audio Trình Duyệt'}`,
              'success'
            );
            if (typeof loadAudioLogs === 'function') loadAudioLogs(1);
            if (typeof loadStorageStats === 'function') loadStorageStats(true);
            return;
          }

          const currentFile = files[currentIndex];
          const pct = Math.round(((currentIndex + 1) / files.length) * 100);

          if (hasFfmpeg) {
            $btn.html(`<i class="fa-solid fa-spinner fa-spin"></i> Nén (${currentIndex + 1}/${files.length} - ${pct}%)...`);
            $.ajax({
              url: ajaxUrl,
              type: 'POST',
              data: {
                action: 'muop_admin_compress_single_audio',
                nonce: nonce,
                file_path: currentFile.path
              },
              success: function(resp) {
                if (typeof resp === 'string') { try { resp = JSON.parse(resp); } catch(e) {} }
                if (resp && resp.success && resp.data) {
                  if (resp.data.compressed) {
                    compressedCount++;
                    totalSavedKb += (resp.data.saved_kb || 0);
                  }
                }
                currentIndex++;
                processNext();
              },
              error: function() {
                currentIndex++;
                processNext();
              }
            });
          } else {
            // Nén trực tiếp bằng Trình Duyệt Web (Web Audio Engine) khi hosting không có FFmpeg
            $btn.html(`<i class="fa-solid fa-spinner fa-spin"></i> Trình duyệt nén (${currentIndex + 1}/${files.length} - ${pct}%)...`);
            if (typeof window.muopCompressAudioInBrowser !== 'function') {
              $btn.prop('disabled', false).html(origHtml);
              muopAlert('Chưa tải được công cụ nén âm thanh trên trình duyệt. Vui lòng nhấn Ctrl+F5 tải lại trang và thử lại!', 'error');
              return;
            }

            window.muopCompressAudioInBrowser(currentFile.url, function(p) {
              $btn.html(`<i class="fa-solid fa-spinner fa-spin"></i> Nén (${currentIndex + 1}/${files.length}) [${p.percent}%]`);
            }).then(function(compResult) {
              if (compResult && compResult.blob && compResult.savedBytes > 0) {
                const fd = new FormData();
                fd.append('action', 'muop_admin_save_client_compressed_audio');
                fd.append('nonce', nonce);
                fd.append('file_path', currentFile.path);
                fd.append('compressed_file', compResult.blob, currentFile.file_name);

                $.ajax({
                  url: ajaxUrl,
                  type: 'POST',
                  data: fd,
                  processData: false,
                  contentType: false,
                  success: function(resp) {
                    if (typeof resp === 'string') { try { resp = JSON.parse(resp); } catch(e) {} }
                    if (resp && resp.success && resp.data && resp.data.status === 'compressed') {
                      compressedCount++;
                      totalSavedKb += (resp.data.saved_kb || Math.round(compResult.savedBytes / 1024));
                    }
                    currentIndex++;
                    processNext();
                  },
                  error: function() {
                    currentIndex++;
                    processNext();
                  }
                });
              } else {
                currentIndex++;
                processNext();
              }
            }).catch(function(err) {
              console.warn('Lỗi nén file ' + currentFile.file_name + ':', err);
              currentIndex++;
              processNext();
            });
          }
        }

        processNext();
      },
      error: function(xhr, status, err) {
        $btn.prop('disabled', false).html(origHtml);
        muopAlert('Lỗi kết nối khi khởi tạo nén audio! Vui lòng thử lại sau.', 'error');
      }
    });
  }

  // Phân trang audio
  $(document).on('click', '.btn-audio-page', function() {
    const p = parseInt($(this).data('page'), 10);
    if (p && !$(this).prop('disabled')) {
      loadAudioLogs(p);
    }
  });

  // Nút lọc audio theo truyện từ bảng 2
  $(document).on('click', '.btn-filter-audio-story', function() {
    const title = $(this).data('story');
    if (title) {
      $('#inputAudioSearch').val(title);
      $('.btn-audio-view[data-view="logs"]').click();
      loadAudioLogs(1);
    }
  });

  // Nghe thử Audio trong Admin Portal
  $(document).on('click', '.btn-admin-play-audio', function() {
    const url = $(this).data('url');
    const title = $(this).data('title') || 'Nghe thử audio';
    if (!url) return;

    if (activeAudioPlayer) {
      activeAudioPlayer.pause();
      activeAudioPlayer = null;
      $('.btn-admin-play-audio').html('<i class="fa-solid fa-play"></i> Nghe thử');
    }

    const audio = new Audio(url);
    activeAudioPlayer = audio;
    const $btn = $(this);
    $btn.html('<i class="fa-solid fa-pause"></i> Đang phát...');

    audio.play().catch(function(e) {
      muopAlert('Không thể phát file âm thanh này!', 'error');
      $btn.html('<i class="fa-solid fa-play"></i> Nghe thử');
    });

    audio.onended = function() {
      $btn.html('<i class="fa-solid fa-play"></i> Nghe thử');
      activeAudioPlayer = null;
    };
  });

  // =========================================================================
  // THỐNG KÊ NGƯỜI ĐANG TRUY CẬP WEB THỜI GIAN THỰC (REAL-TIME ONLINE VISITORS)
  // =========================================================================
  let onlineVisitorsPollingTimer = null;

  function loadRealtimeOnlineVisitors(renderTable = false) {
    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_get_realtime_online_visitors',
        nonce: muopConfig.nonce
      },
      success: function(res) {
        if (typeof res === 'string') {
          try { res = JSON.parse(res); } catch (e) {}
        }
        if (res && res.success && res.data) {
          const d = res.data;
          const total = Number(d.total_online || 0);
          const guests = Number(d.guest_online || 0);
          const members = Number(d.member_online || 0);

          // Cập nhật Topbar
          $('#topbarLiveOnlineCount, #sidebarLiveOnlineCount, #sidebarNavLiveOnlineCount, #userDropdownLiveOnlineCount').text(total.toLocaleString());

          // Cập nhật Tab Thống kê & Phân tích
          $('#statAnalyticsLiveOnlineChip').text(total.toLocaleString());
          $('#statAnalyticsLiveOnline').text(total.toLocaleString());
          $('#statAnalyticsLiveGuests').text(guests.toLocaleString());
          $('#statAnalyticsLiveMembers').text(members.toLocaleString());

          // Cập nhật Tab Khách đọc truyện
          $('#statVisitorLiveOnline').text(total.toLocaleString());
          $('#statVisitorLiveGuests').text(guests.toLocaleString());
          $('#statVisitorLiveMembers').text(members.toLocaleString());

          // Cập nhật Modal
          $('#modalOnlineTotalCount').text(total.toLocaleString());
          $('#modalOnlineGuestsCount').text(guests.toLocaleString());
          $('#modalOnlineMembersCount').text(members.toLocaleString());
          if (d.server_time) {
            $('#modalOnlineServerTime').text(d.server_time);
          }

          // Render bảng nếu modal đang mở hoặc được yêu cầu
          if (renderTable || $('#modalRealtimeOnlineVisitors').is(':visible')) {
            const $tbody = $('#modalOnlineVisitorsTbody');
            const visitors = d.visitors || [];
            if (visitors.length === 0) {
              $tbody.html('<tr><td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted); font-style: italic;">Hiện chưa ghi nhận khách đang truy cập trong 5 phút gần đây.</td></tr>');
            } else {
              let rowsHtml = '';
              visitors.forEach(function(v, idx) {
                const isMember = Number(v.user_id) > 0;
                const userBadge = isMember 
                  ? `<span class="badge" style="background:#faf5ff;color:#7c3aed;border:1px solid #e9d5ff;font-weight:700;"><i class="fa-solid fa-id-badge"></i> ${escapeVisitorHtml(v.user_name)}</span>`
                  : `<span class="badge" style="background:#f3f4f6;color:#4b5563;border:1px solid #e5e7eb;"><i class="fa-solid fa-user-secret"></i> Khách vãng lai</span>`;

                const pageLink = v.page_url 
                  ? `<a href="${escapeVisitorHtml(v.page_url)}" target="_blank" style="color:var(--primary-green);font-weight:600;display:inline-flex;align-items:center;gap:4px;" title="Mở trang này"><i class="fa-solid fa-link" style="font-size:11px;"></i> ${escapeVisitorHtml(v.page_title || v.page_url)}</a>`
                  : `<span style="color:var(--text-muted);">${escapeVisitorHtml(v.page_title || 'Trang chủ')}</span>`;

                let devIcon = 'fa-desktop';
                if (v.device_type === 'Điện thoại') devIcon = 'fa-mobile-screen-button';
                else if (v.device_type === 'Máy tính bảng') devIcon = 'fa-tablet-screen-button';

                rowsHtml += `
                  <tr>
                    <td style="text-align: center; color: var(--text-muted); font-weight: 600;">${idx + 1}</td>
                    <td>${userBadge}</td>
                    <td><code style="background:var(--bg-card);padding:2px 6px;border-radius:4px;border:1px solid var(--border-color);font-size:12px;">${escapeVisitorHtml(v.ip_display || v.ip_address)}</code></td>
                    <td><span style="font-size:12.5px;color:var(--text-main);display:inline-flex;align-items:center;gap:5px;"><i class="fa-solid ${devIcon}" style="color:var(--text-muted);"></i> ${escapeVisitorHtml(v.device_type || 'Máy tính')}</span></td>
                    <td>${pageLink}</td>
                    <td style="text-align: center;"><span class="badge" style="background:#dcfce7;color:#15803d;font-size:11.5px;padding:3px 8px;border-radius:12px;font-weight:600;"><i class="fa-solid fa-circle-dot" style="font-size:8px;"></i> ${escapeVisitorHtml(v.active_time_text || 'Vừa xong')}</span></td>
                  </tr>
                `;
              });
              $tbody.html(rowsHtml);
            }
          }
        }
      }
    });
  }

  // Khởi động load số người online ngay khi mở trang admin
  loadRealtimeOnlineVisitors(false);

  // Tự động polling cập nhật số người online mỗi 20 giây
  clearInterval(onlineVisitorsPollingTimer);
  onlineVisitorsPollingTimer = setInterval(function() {
    loadRealtimeOnlineVisitors(false);
  }, 20000);

  // Hàm mở Modal Danh sách khách đang truy cập website thời gian thực (Hình 3)
  window.muopOpenRealtimeOnlineModal = function() {
    const $modal = $('#modalRealtimeOnlineVisitors');
    $modal.css('display', 'flex').show();
    $modal.find('.db-table-scroll-wrapper, .table-responsive, .db-table-container').show();
    $('#modalOnlineVisitorsTbody').html('<tr><td colspan="6" style="text-align: center; padding: 30px; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin" style="font-size: 20px; margin-bottom: 8px; display: block; color: #16a34a;"></i>Đang tải danh sách người online...</td></tr>');
    if (typeof loadRealtimeOnlineVisitors === 'function') {
      loadRealtimeOnlineVisitors(true);
    }
    setTimeout(function() {
      if (typeof initTableScrollControls === 'function') {
        initTableScrollControls();
      }
      $modal.find('.db-table-container, .table-responsive').trigger('check-table-scroll');
    }, 150);
  };

  // Bấm nút Topbar hoặc các thẻ KPI/thẻ số người xem thực tế để mở Popup danh sách chi tiết (Hình 2 -> Hình 3)
  $(document).on('click', '#btnOpenRealtimeOnlineModal, #statAnalyticsLiveOnlineCard, .card-open-realtime-modal, .btn-text-open-realtime, #statAnalyticsLiveOnlineChip', function(e) {
    e.preventDefault();
    e.stopPropagation();
    window.muopOpenRealtimeOnlineModal();
  });

  // Đóng Popup Online
  $(document).on('click', '.btn-close-modal-online', function(e) {
    e.preventDefault();
    $('#modalRealtimeOnlineVisitors').hide();
  });

  $('#modalRealtimeOnlineVisitors').on('click', function(e) {
    if (e.target === this) {
      $(this).hide();
    }
  });

  // Bấm nút Làm mới trong Popup Online
  $('#btnRefreshOnlineVisitorsList').on('click', function() {
    const $btn = $(this);
    $btn.prop('disabled', true).html('<i class="fa-solid fa-rotate-right fa-spin"></i> Đang tải...');
    loadRealtimeOnlineVisitors(true);
    setTimeout(function() {
      $btn.prop('disabled', false).html('<i class="fa-solid fa-rotate-right"></i> Làm mới');
    }, 600);
  });

  // =========================================================================
  // TRA CỨU & THỐNG KÊ LƯỢT CLICK THEO BỘ TRUYỆN (AFFILIATE STATS)
  // =========================================================================
  let affStorySearchTimer = null;

  // Gõ từ khóa tìm truyện trong tab Affiliate
  $('#inputAffiliateStorySearch').on('input', function() {
    const kw = $(this).val().trim();
    clearTimeout(affStorySearchTimer);
    const $drop = $('#affiliateStoryDropdown');

    if (!kw) {
      $drop.hide().empty();
      return;
    }

    affStorySearchTimer = setTimeout(function() {
      $.ajax({
        url: muopConfig.ajaxUrl,
        type: 'POST',
        data: {
          action: 'muop_get_affiliate_story_stats',
          keyword: kw,
          nonce: muopConfig.nonce
        },
        success: function(res) {
          if (!res || !res.success || !res.data || !res.data.results) {
            $drop.hide().empty();
            return;
          }
          const list = res.data.results;
          if (!list.length) {
            $drop.html('<div style="padding: 12px; color: var(--text-muted); font-size: 13px; text-align: center;">Không tìm thấy truyện nào khớp!</div>').show();
            return;
          }
          let itemsHtml = '';
          list.forEach(function(item) {
            itemsHtml += '<div class="aff-story-item" data-id="' + item.ID + '" data-title="' + escapeVisitorHtml(item.post_title) + '" style="padding: 10px 14px; border-bottom: 1px solid var(--border-light); cursor: pointer; display: flex; align-items: center; justify-content: space-between;">' +
              '<div>' +
                '<span style="font-weight: 600; font-size: 13.5px; color: var(--text-color);">' + escapeVisitorHtml(item.post_title) + '</span>' +
                '<span style="font-size: 11px; color: var(--text-muted); margin-left: 8px;">(ID: #' + item.ID + ')</span>' +
              '</div>' +
              '<span class="badge" style="background: #fff7ed; color: #ea580c; font-weight: 700; font-size: 11px;">' + (item.total_clicks || 0) + ' clicks</span>' +
            '</div>';
          });
          $drop.html(itemsHtml).show();
        }
      });
    }, 300);
  });

  // Bấm chọn truyện trong danh sách gợi ý
  $(document).on('click', '.aff-story-item', function() {
    const sId = $(this).data('id');
    const sTitle = $(this).data('title');
    $('#inputAffiliateStorySearch').val(sTitle);
    $('#affiliateStoryDropdown').hide().empty();
    loadAffiliateStoryStats(sId);
  });

  // Bấm nút Tìm kiếm
  $('#btnAffiliateSearchStory').on('click', function() {
    const kw = $('#inputAffiliateStorySearch').val().trim();
    if (!kw) return;
    const firstItem = $('#affiliateStoryDropdown .aff-story-item').first();
    if (firstItem.length) {
      firstItem.click();
    } else {
      $('#inputAffiliateStorySearch').trigger('input');
    }
  });

  // Click ra ngoài để đóng dropdown
  $(document).on('click', function(e) {
    if (!$(e.target).closest('#inputAffiliateStorySearch, #affiliateStoryDropdown').length) {
      $('#affiliateStoryDropdown').hide();
    }
  });

  // Hàm tải chi tiết thống kê lượt click của truyện đã chọn
  function loadAffiliateStoryStats(storyId) {
    if (!storyId) return;
    const $resBox = $('#affiliateStoryStatsResult');
    const $chapBody = $('#affiliateStoryChaptersBody');

    $chapBody.html('<tr><td colspan="8" style="text-align: center; padding: 25px; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin" style="font-size: 18px; margin-bottom: 6px; display: block; color: #ea580c;"></i>Đang thống kê chi tiết lượt click của truyện...</td></tr>');
    $resBox.show();

    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_get_affiliate_story_stats',
        story_id: storyId,
        nonce: muopConfig.nonce
      },
      success: function(res) {
        if (!res || !res.success || !res.data) {
          $chapBody.html('<tr><td colspan="8" style="text-align: center; padding: 20px; color: #dc2626;">Không thể tải dữ liệu thống kê của bộ truyện này!</td></tr>');
          return;
        }

        const data = res.data;
        const story = data.story || {};
        const sum = data.summary || {};
        const dates = sum.dates || {};
        const chapters = data.chapters || [];

        // Tiêu đề & Link truyện
        $('#affiliateSelectedStoryTitle').text(story.title || ('Truyện #' + storyId));
        if (story.url) {
          $('#affiliateSelectedStoryActions').html('<a href="' + escapeVisitorHtml(story.url) + '" target="_blank" class="btn btn-outline btn-xs" style="padding: 4px 10px; font-size: 12px; color: #ea580c; border-color: #fed7aa;"><i class="fa-solid fa-arrow-up-right-from-square"></i> Xem truyện</a>');
        }

        // 4 Thẻ KPI
        $('#statAffStoryTotal').text(Number(sum.total_clicks || 0).toLocaleString());
        $('#statAffStorySubTotal').text('Shopee: ' + (sum.shopee_clicks || 0) + ' | TikTok: ' + (sum.tiktok_clicks || 0));

        $('#statAffStoryToday').text(Number(sum.today_clicks || 0).toLocaleString());
        $('#statAffStoryTodayDate').text('Ngày: ' + (dates.today ? dates.today.split('-').reverse().join('/') : '--'));

        $('#statAffStoryYesterday').text(Number(sum.yesterday_clicks || 0).toLocaleString());
        $('#statAffStoryYesterdayDate').text('Ngày: ' + (dates.yesterday ? dates.yesterday.split('-').reverse().join('/') : '--'));

        $('#statAffStoryDayBefore').text(Number(sum.day_before_clicks || 0).toLocaleString());
        $('#statAffStoryDayBeforeDate').text('Ngày: ' + (dates.day_before ? dates.day_before.split('-').reverse().join('/') : '--'));

        // Bảng chi tiết từng chương
        if (!chapters.length) {
          $chapBody.html('<tr><td colspan="8" style="text-align: center; padding: 25px; color: var(--text-muted);"><i class="fa-solid fa-circle-info" style="margin-right: 6px;"></i>Bộ truyện này chưa ghi nhận lượt click mở khóa nào.</td></tr>');
          return;
        }

        let chapRows = '';
        chapters.forEach(function(ch) {
          const cNum = ch.chapter_num ? ('Chương ' + ch.chapter_num) : 'Chung / Giới thiệu';
          const lastTime = ch.last_clicked ? ch.last_clicked.split(' ')[1] + ' ' + ch.last_clicked.split(' ')[0].split('-').reverse().join('/') : '--';

          chapRows += '<tr>' +
            '<td style="text-align: center; font-weight: 700; color: var(--text-color);">' + escapeVisitorHtml(cNum) + '</td>' +
            '<td style="text-align: center; font-weight: 800; color: #ea580c; font-size: 14px;">' + Number(ch.total_clicks || 0).toLocaleString() + '</td>' +
            '<td style="text-align: center;"><span class="badge" style="background: #FFF3E0; color: #D84315; font-weight: 700;">' + (ch.shopee_clicks || 0) + '</span></td>' +
            '<td style="text-align: center;"><span class="badge" style="background: #EDE7F6; color: #4A148C; font-weight: 700;">' + (ch.tiktok_clicks || 0) + '</span></td>' +
            '<td style="text-align: center; font-weight: 700; color: #16a34a;">' + (ch.today_clicks || 0) + '</td>' +
            '<td style="text-align: center; font-weight: 700; color: #0284c7;">' + (ch.yesterday_clicks || 0) + '</td>' +
            '<td style="text-align: center; font-weight: 700; color: #7c3aed;">' + (ch.day_before_clicks || 0) + '</td>' +
            '<td style="text-align: center; font-size: 12px; color: var(--text-muted);">' + escapeVisitorHtml(lastTime) + '</td>' +
          '</tr>';
        });
        $chapBody.html(chapRows);
      },
      error: function() {
        $chapBody.html('<tr><td colspan="8" style="text-align: center; padding: 20px; color: #dc2626;">Lỗi kết nối máy chủ khi tra cứu thống kê truyện!</td></tr>');
      }
    });
  }

  const VIVU_HISTORY_KEY = 'muop_vivu_crawler_history';
  let currentVivuStory = null;
  let currentVivuResults = [];
  let isVivuCrawling = false;
  let shouldStopVivu = false;

  function getVivuHistory() {
    try {
      const data = localStorage.getItem(VIVU_HISTORY_KEY);
      return data ? JSON.parse(data) : [];
    } catch(e) {
      return [];
    }
  }

  function saveVivuHistoryList(list) {
    try {
      localStorage.setItem(VIVU_HISTORY_KEY, JSON.stringify(list.slice(0, 30)));
    } catch(e) {}
  }

  function renderVivuHistoryTable() {
    const list = getVivuHistory();
    const $tbody = $('#vivuHistoryListBody');
    const $empty = $('#vivuHistoryEmpty');

    if (!list.length) {
      $tbody.html('');
      $empty.show();
      return;
    }

    $empty.hide();
    let html = '';
    list.forEach(function(item, idx) {
      html += '<tr>';
      html += '<td style="text-align: center; font-weight: 600;">' + (idx + 1) + '</td>';
      html += '<td><strong style="color: var(--text-color);">' + $('<div>').text(item.title).html() + '</strong><br><small style="color: var(--text-muted);">' + $('<div>').text(item.url || '').html() + '</small></td>';
      html += '<td>' + $('<div>').text(item.author || 'Chưa rõ').html() + '</td>';
      html += '<td style="text-align: center;"><span class="badge" style="background: #e0f2fe; color: #0369a1; font-weight: 700;">' + (item.total_chapters || 0) + ' ch</span></td>';
      html += '<td style="text-align: center; font-weight: 600;">' + Number(item.total_words || 0).toLocaleString() + ' từ</td>';
      html += '<td style="text-align: center; color: var(--text-muted); font-size: 12px;">' + (item.created_at || '') + '</td>';
      html += '<td style="text-align: center; white-space: nowrap;">';
      html += '  <button type="button" class="btn btn-secondary btn-xs btn-load-vivu-history" data-id="' + item.id + '" title="Xem lại" style="margin-right: 4px;"><i class="fa-solid fa-eye"></i> Xem</button>';
      html += '  <button type="button" class="btn btn-success btn-xs btn-download-vivu-history" data-id="' + item.id + '" title="Tải file .txt" style="margin-right: 4px;"><i class="fa-solid fa-download"></i> Tải .txt</button>';
      html += '  <button type="button" class="btn btn-danger btn-xs btn-delete-vivu-history" data-id="' + item.id + '" title="Xóa"><i class="fa-solid fa-trash-can"></i></button>';
      html += '</td>';
      html += '</tr>';
    });

    $tbody.html(html);
  }

  // 1. Phân tích & Lấy thông tin truyện
  $('#btnVivuFetchInfo').on('click', function(e) {
    e.preventDefault();
    const rawUrl = $('#vivuStoryUrl').val().trim();
    if (!rawUrl) {
      muopAlert('Vui lòng nhập đường dẫn truyện trên VivuTruyen.net!', 'warning');
      $('#vivuStoryUrl').focus();
      return;
    }

    const $btn = $(this);
    $btn.prop('disabled', true).html('<i class="fa-solid fa-circle-notch fa-spin"></i> Đang phân tích...');

    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_vivu_fetch_story_info',
        url: rawUrl,
        nonce: muopConfig.nonce
      },
      success: function(res) {
        $btn.prop('disabled', false).html('<i class="fa-solid fa-magnifying-glass"></i> 1. Phân Tích & Lấy Thông Tin');
        if (!res.success) {
          muopAlert(res.data ? res.data.message : 'Không thể lấy thông tin truyện!', 'error');
          return;
        }

        currentVivuStory = res.data;
        renderVivuStoryPreview(currentVivuStory);
        muopAlert('Đã tìm thấy truyện: "' + currentVivuStory.title + '" với ' + currentVivuStory.total_chaps + ' chương!', 'success');
      },
      timeout: 60000,
      error: function(xhr, status, error) {
        $btn.prop('disabled', false).html('<i class="fa-solid fa-magnifying-glass"></i> 1. Phân Tích & Lấy Thông Tin');
        muopAlert(handleAjaxError(xhr, status, error, 'Không thể kết nối đến máy chủ để lấy thông tin truyện!'), 'error');
      }
    });
  });

  // Render Story Preview Box
  function renderVivuStoryPreview(data) {
    $('#vivuTitleDisplay').text(data.title || 'Không có tiêu đề');
    $('#vivuAuthorDisplay').text(data.author || 'Chưa rõ');
    $('#vivuGenresDisplay').text(data.genres || 'Đang cập nhật');
    $('#vivuStatusDisplay').text(data.status || 'Đang tiến hành');
    $('#vivuBadgeTotalChaps').text(data.total_chaps + ' Chương');
    $('#vivuDescDisplay').text(data.description || 'Chưa có tóm tắt văn án.');
    if (data.cover) {
      $('#vivuCoverImg').attr('src', data.cover);
    } else {
      $('#vivuCoverImg').attr('src', '');
    }

    // Render Chapters Checkboxes Grid
    const $grid = $('#vivuChaptersGrid');
    $grid.html('');

    (data.chapters || []).forEach(function(chap) {
      const itemHtml = '<label style="display: flex; align-items: center; gap: 8px; font-size: 13px; padding: 5px 8px; border-radius: 4px; background: #f8fafc; border: 1px solid #e2e8f0; cursor: pointer; user-select: none;">' +
        '<input type="checkbox" class="vivu-chap-checkbox" value="' + chap.index + '" data-url="' + $('<div>').text(chap.url).html() + '" data-title="' + $('<div>').text(chap.title).html() + '" checked style="accent-color: #0284c7; width: 15px; height: 15px;" />' +
        '<span style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="' + $('<div>').text(chap.title).html() + '">' +
        '<strong>#' + chap.index + '</strong> ' + $('<div>').text(chap.title).html() +
        '</span>' +
      '</label>';
      $grid.append(itemHtml);
    });

    updateVivuSelectedSummary();

    $('#vivuStoryPreviewBox').slideDown(300);
    $('#vivuProgressBox').hide();
    $('#vivuResultBox').hide();

    $('html, body').animate({ scrollTop: $('#vivuStoryPreviewBox').offset().top - 80 }, 300);
  }

  // Update selected count summary
  function updateVivuSelectedSummary() {
    const total = $('.vivu-chap-checkbox').length;
    const selected = $('.vivu-chap-checkbox:checked').length;
    $('#vivuSelectedCount').text(selected);
    $('#vivuTotalCount').text(total);
    $('#vivuSelectAllChaps').prop('checked', selected > 0 && selected === total);
  }

  // Toggle Select All
  $('#vivuSelectAllChaps').on('change', function() {
    const checked = $(this).is(':checked');
    $('.vivu-chap-checkbox').prop('checked', checked);
    updateVivuSelectedSummary();
  });

  // Individual checkbox change
  $(document).on('change', '.vivu-chap-checkbox', function() {
    updateVivuSelectedSummary();
  });

  // Cancel Preview
  $('#btnVivuCancelPreview').on('click', function() {
    $('#vivuStoryPreviewBox').slideUp(250);
  });

  // Stop Crawling
  $('#btnVivuStopCrawl').on('click', function() {
    shouldStopVivu = true;
    $(this).prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang dừng...');
  });

  // 2. Bắt đầu tải toàn bộ nội dung chương
  $('#btnVivuStartCrawl').on('click', function() {
    if (!currentVivuStory) return;

    const selectedChaps = [];
    $('.vivu-chap-checkbox:checked').each(function() {
      selectedChaps.push({
        index: parseInt($(this).val(), 10),
        title: $(this).data('title'),
        url: $(this).data('url')
      });
    });

    if (!selectedChaps.length) {
      muopAlert('Vui lòng chọn ít nhất 1 chương để tải!', 'warning');
      return;
    }

    const batchSize = parseInt($('#vivuBatchSize').val(), 10) || 2;
    currentVivuResults = [];
    isVivuCrawling = true;
    shouldStopVivu = false;

    $('#btnVivuStopCrawl').prop('disabled', false).html('<i class="fa-solid fa-pause"></i> Tạm dừng tải');
    $('#vivuProgressBox').slideDown(250);
    $('#vivuResultBox').hide();

    // Reset Progress Bar
    $('#vivuProgressBar').css('width', '0%');
    $('#vivuProgressPercentText').text('0%');
    $('#vivuProgressStatusText').text('Đang chuẩn bị tải ' + selectedChaps.length + ' chương...');
    $('#vivuProgressDetail').text('Đã tải 0/' + selectedChaps.length + ' chương (0%)');

    $('html, body').animate({ scrollTop: $('#vivuProgressBox').offset().top - 80 }, 300);

    // Queue processor
    let currentIndex = 0;

    function processNextBatch() {
      if (shouldStopVivu) {
        isVivuCrawling = false;
        $('#vivuProgressStatusText').text('Đã tạm dừng tải theo yêu cầu.');
        muopAlert('Đã tạm dừng quá trình lấy truyện!', 'info');
        if (currentVivuResults.length > 0) {
          finalizeVivuResults(selectedChaps.length);
        }
        return;
      }

      if (currentIndex >= selectedChaps.length) {
        // Complete!
        isVivuCrawling = false;
        finalizeVivuResults(selectedChaps.length);
        return;
      }

      const batch = selectedChaps.slice(currentIndex, currentIndex + batchSize);
      const batchNames = batch.map(function(c) { return '#' + c.index; }).join(', ');
      $('#vivuProgressStatusText').html('Đang tải chương: <strong>' + batchNames + '</strong>...');

      $.ajax({
        url: muopConfig.ajaxUrl,
        type: 'POST',
        data: {
          action: 'muop_vivu_fetch_chapters_batch',
          chapters: batch,
          nonce: muopConfig.nonce
        },
        success: function(res) {
          if (res.success && res.data && res.data.results) {
            res.data.results.forEach(function(item) {
              currentVivuResults.push(item);
            });
          }

          currentIndex += batch.length;
          const pct = Math.min(100, Math.round((currentIndex / selectedChaps.length) * 100));
          $('#vivuProgressBar').css('width', pct + '%');
          $('#vivuProgressPercentText').text(pct + '%');
          $('#vivuProgressDetail').text('Đã tải thành công ' + Math.min(currentIndex, selectedChaps.length) + '/' + selectedChaps.length + ' chương (' + pct + '%)');

          // Small delay (200ms) to avoid overwhelming remote server
          setTimeout(processNextBatch, 200);
        },
        error: function(xhr, status, error) {
          console.warn('Lỗi tải batch vivu:', error);
          currentIndex += batch.length;
          setTimeout(processNextBatch, 300);
        }
      });
    }

    processNextBatch();
  });

  // Tạo định dạng văn bản file hoàn chỉnh
  function buildVivuCompleteText(story, results) {
    let out = '';
    out += '================================================================================\n';
    out += 'THÔNG TIN TRUYỆN: ' + (story.title || '').toUpperCase() + '\n';
    out += '================================================================================\n';
    out += 'Tác giả: ' + (story.author || 'Chưa rõ') + '\n';
    out += 'Thể loại: ' + (story.genres || 'Đang cập nhật') + '\n';
    out += 'Trạng thái: ' + (story.status || 'Đang tiến hành') + '\n';
    out += 'Nguồn gốc: ' + (story.story_url || '') + '\n';
    out += 'Tổng số chương thu thập: ' + results.length + '\n';
    out += 'Thời gian lấy dữ liệu: ' + (new Date()).toLocaleString('vi-VN') + '\n';
    out += '================================================================================\n\n';

    if (story.description) {
      out += '--------------------------------------------------------------------------------\n';
      out += 'VĂN ÁN / MÔ TẢ TRUYỆN\n';
      out += '--------------------------------------------------------------------------------\n';
      out += story.description.trim() + '\n\n';
    }

    out += '================================================================================\n';
    out += 'NỘI DUNG CHI TIẾT CÁC CHƯƠNG\n';
    out += '================================================================================\n\n';

    // Sort results by index ascending
    results.sort(function(a, b) { return a.index - b.index; });

    results.forEach(function(chap) {
      out += '--------------------------------------------------------------------------------\n';
      out += (chap.title || ('Chương ' + chap.index)).toUpperCase() + '\n';
      out += '--------------------------------------------------------------------------------\n\n';
      out += (chap.content || '').trim() + '\n\n\n';
    });

    return out;
  }

  // Kết thúc quá trình crawl và hiển thị kết quả
  function finalizeVivuResults(expectedTotal) {
    $('#vivuProgressBox').slideUp(200);

    let totalWords = 0;
    currentVivuResults.forEach(function(r) { totalWords += (r.words || 0); });

    const completeText = buildVivuCompleteText(currentVivuStory, currentVivuResults);
    $('#vivuPreviewTextarea').val(completeText);
    $('#vivuFileSizeEstimate').text('Độ dài: ~' + Number(completeText.length).toLocaleString() + ' ký tự (' + Number(totalWords).toLocaleString() + ' từ)');

    $('#vivuResultTitle').text('Đã Thu Thập Hoàn Tất Toàn Bộ Truyện!');
    $('#vivuResultStats').text('Đã tải thành công ' + currentVivuResults.length + '/' + expectedTotal + ' chương. Tổng cộng ' + Number(totalWords).toLocaleString() + ' từ.');

    $('#vivuResultBox').slideDown(300);
    $('html, body').animate({ scrollTop: $('#vivuResultBox').offset().top - 80 }, 300);

    // Save to Local History
    const historyItem = {
      id: 'vivu_' + Date.now(),
      title: currentVivuStory.title,
      url: currentVivuStory.story_url,
      author: currentVivuStory.author,
      genres: currentVivuStory.genres,
      total_chapters: currentVivuResults.length,
      total_words: totalWords,
      created_at: (new Date()).toLocaleString('vi-VN'),
      full_text: completeText
    };

    let list = getVivuHistory();
    list.unshift(historyItem);
    saveVivuHistoryList(list);
    renderVivuHistoryTable();

    muopAlert('Thu thập thành công ' + currentVivuResults.length + ' chương! Bạn có thể Tải file .txt hoặc Chuyển sang Tách truyện ngay bây giờ.', 'success');
  }

  // Nút 1: Tải File .txt
  $('#btnVivuDownloadTxt').on('click', function() {
    const text = $('#vivuPreviewTextarea').val();
    if (!text) return;
    const blob = new Blob([text], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    const safeTitle = (currentVivuStory && currentVivuStory.title ? currentVivuStory.title : 'Truyen_Vivu')
      .replace(/[^a-zA-Z0-9\u00C0-\u1EF9]+/g, '_')
      .replace(/^_+|_+$/g, '');
    a.download = safeTitle + '_Full.txt';
    if (document.body) {
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
    }
    URL.revokeObjectURL(url);
    muopAlert('Đang tải file "' + a.download + '" về máy của bạn...', 'success');
  });

  // Nút 2: Chuyển Sang Tách Truyện Tự Động
  $('#btnVivuSendToSplitter').on('click', function() {
    const text = $('#vivuPreviewTextarea').val();
    if (!text) return;

    // Chuyển sang tab admTabSplitter
    switchAdminTab('admTabSplitter');

    // Nạp sẵn toàn bộ văn bản vào khung textarea tách truyện
    $('#splitterRawText').val(text);

    // Cuộn tới vị trí khung dán truyện
    setTimeout(function() {
      $('html, body').animate({ scrollTop: $('#splitterRawText').offset().top - 120 }, 300);
      muopAlert('Đã nạp toàn bộ nội dung truyện vào công cụ Tách truyện tự động!', 'success');
    }, 200);
  });

  // Nút 3: Sao Chép Toàn Bộ
  $('#btnVivuCopyAll').on('click', function() {
    const text = $('#vivuPreviewTextarea').val();
    if (!text) return;
    navigator.clipboard.writeText(text).then(function() {
      muopAlert('Đã sao chép toàn bộ nội dung truyện vào bộ nhớ tạm (Clipboard)!', 'success');
    }).catch(function() {
      $('#vivuPreviewTextarea').select();
      document.execCommand('copy');
      muopAlert('Đã sao chép vào bộ nhớ tạm!', 'success');
    });
  });

  // Xem lại 1 truyện từ lịch sử
  $(document).on('click', '.btn-load-vivu-history', function() {
    const id = $(this).data('id');
    const list = getVivuHistory();
    const item = list.find(function(it) { return it.id === id; });
    if (!item || !item.full_text) {
      muopAlert('Không tìm thấy nội dung truyện!', 'error');
      return;
    }

    currentVivuStory = {
      title: item.title,
      author: item.author,
      genres: item.genres,
      story_url: item.url
    };

    $('#vivuPreviewTextarea').val(item.full_text);
    $('#vivuResultTitle').text('Xem Lại Truyện: ' + item.title);
    $('#vivuResultStats').text('Đã lưu ' + item.total_chapters + ' chương. Tổng cộng ' + Number(item.total_words || 0).toLocaleString() + ' từ.');
    $('#vivuFileSizeEstimate').text('Độ dài: ~' + Number(item.full_text.length).toLocaleString() + ' ký tự');

    $('#vivuStoryPreviewBox').hide();
    $('#vivuProgressBox').hide();
    $('#vivuResultBox').slideDown(300);
    $('html, body').animate({ scrollTop: $('#vivuResultBox').offset().top - 80 }, 300);
  });

  // Tải file .txt từ 1 item lịch sử
  $(document).on('click', '.btn-download-vivu-history', function() {
    const id = $(this).data('id');
    const list = getVivuHistory();
    const item = list.find(function(it) { return it.id === id; });
    if (!item || !item.full_text) return;

    const blob = new Blob([item.full_text], { type: 'text/plain;charset=utf-8' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    const safeTitle = (item.title || 'Truyen_Vivu')
      .replace(/[^a-zA-Z0-9\u00C0-\u1EF9]+/g, '_')
      .replace(/^_+|_+$/g, '');
    a.download = safeTitle + '_Full.txt';
    if (document.body) {
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
    }
    URL.revokeObjectURL(url);
    muopAlert('Đang tải file "' + a.download + '" về máy...', 'success');
  });

  // Xóa 1 item lịch sử
  $(document).on('click', '.btn-delete-vivu-history', function() {
    const id = $(this).data('id');
    muopConfirm('Bạn có chắc chắn muốn xóa bản ghi này khỏi lịch sử lấy truyện?', function() {
      let list = getVivuHistory();
      list = list.filter(function(it) { return it.id !== id; });
      saveVivuHistoryList(list);
      renderVivuHistoryTable();
      muopAlert('Đã xóa bản ghi khỏi lịch sử!', 'success');
    }, null, { isDanger: true, confirmText: 'Xóa' });
  });

  // Xóa toàn bộ lịch sử
  $('#btnClearVivuHistory').on('click', function(e) {
    e.preventDefault();
    muopConfirm('Bạn có chắc chắn muốn xóa sạch toàn bộ lịch sử lấy crawl tự động không?', function() {
      try {
        localStorage.removeItem(VIVU_HISTORY_KEY);
      } catch(e) {}
      renderVivuHistoryTable();
      muopAlert('Đã xóa toàn bộ lịch sử lấy crawl tự động!', 'success');
    }, null, { isDanger: true, confirmText: 'Xóa Tất Cả' });
  });

  // Khởi tạo bảng lịch sử ban đầu
  renderVivuHistoryTable();

  // Nominate change
  $(document).on('change_nominate', function(e, storyId, val) {
    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_admin_action',
        sub_action: 'nominate_story',
        story_id: storyId,
        nominate_type: val,
        nonce: muopConfig.nonce
      },
      success: function(res) {
        $('#tableAdminStories .adm-story-row[data-story-id="' + storyId + '"]').data('nominate', val).attr('data-nominate', val);
        muopAlert(res.data ? res.data.message : 'Đã cập nhật đề cử!', 'success');
      },
      error: function(xhr, status, error) {
        muopAlert(handleAjaxError(xhr, status, error, 'Lỗi cập nhật đề cử!'), 'error');
      }
    });
  });

  // Role change
  $(document).on('change_role', function(e, userId, newRole) {
    var $row = $('#adminUserRow_' + userId);
    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_admin_action',
        sub_action: 'change_user_role',
        user_id: userId,
        new_role: newRole,
        nonce: muopConfig.nonce
      },
      success: function(res) {
        if (res.success) {
          if ($row.length) {
            $row.attr('data-role', newRole);
          }
          muopAlert(res.data ? res.data.message : 'Đã đổi quyền người dùng!', 'success');
        } else {
          muopAlert(res.data ? res.data.message : 'Lỗi đổi quyền người dùng!', 'error');
        }
      },
      error: function(xhr, status, error) {
        muopAlert(handleAjaxError(xhr, status, error, 'Lỗi đổi quyền người dùng!'), 'error');
      }
    });
  });

  // Create user form submit
  $('#formAdminCreateUser').on('submit', function(e) {
    e.preventDefault();
    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: $(this).serialize() + '&action=muop_admin_action&sub_action=create_user&nonce=' + muopConfig.nonce,
      success: function(res) {
        if (res.success) {
          muopAlert(res.data ? res.data.message : 'Thêm người dùng thành công!', 'success', function() {
            window.location.reload();
          });
        } else {
          muopAlert(res.data ? res.data.message : 'Lỗi thêm người dùng!', 'error');
        }
      },
      error: function(xhr, status, error) {
        muopAlert(handleAjaxError(xhr, status, error, 'Lỗi kết nối khi thêm người dùng!'), 'error');
      }
    });
  });

  // =========================================================================
  // 12. QUẢN LÝ TÍNH NĂNG & NÂNG CẤP HỆ THỐNG MỚI (HIỂN THỊ ĐẦU TRANG)
  // =========================================================================
  $('#btnToggleAddFeatureBox').on('click', function() {
    $('#boxAdminAddFeature').slideToggle(200);
  });
  $('#btnCloseAddFeatureBox, #btnCancelAddFeature').on('click', function() {
    $('#boxAdminAddFeature').slideUp(200);
  });

  $('#formAdminAddFeature').on('submit', function(e) {
    e.preventDefault();
    const $btn = $('#btnSaveAddFeature');
    const orig = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang lưu...');

    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: $(this).serialize() + '&action=muop_admin_add_feature_update&nonce=' + muopConfig.nonce,
      success: function(res) {
        $btn.prop('disabled', false).html(orig);
        if (res.success && res.data && res.data.feature) {
          const cf = res.data.feature;
          const html = `
            <div class="adm-feature-card is-custom-feature" data-id="${cf.id}" style="background: #f0fdf4; border: 1.5px solid #86efac; border-radius: var(--radius-md); padding: 16px 18px; display: flex; flex-direction: column; gap: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.02); animation: fadeIn 0.3s ease;">
              <div style="display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap;">
                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                  <span class="badge badge-hot" style="font-size: 11px; font-weight: 800; padding: 3px 8px;">${cf.badge || 'MỚI'}</span>
                  <span class="badge badge-approved" style="font-size: 11px;">${cf.version}</span>
                  <span style="font-size: 12px; color: var(--text-muted); background: rgba(0,0,0,0.04); padding: 2px 8px; border-radius: 4px;">${cf.category}</span>
                  <h5 style="margin: 0; font-size: 14.5px; font-weight: 700; color: var(--text-color);">${$('<div>').text(cf.title).html()}</h5>
                </div>
                <div style="display: flex; align-items: center; gap: 8px;">
                  <span style="font-size: 11.5px; color: #94a3b8;"><i class="fa-regular fa-clock"></i> ${cf.created_at}</span>
                  <button type="button" class="btn btn-secondary btn-xs btn-delete-custom-feature" data-id="${cf.id}" style="color: #ef4444; border-color: #fecaca; background: #fff5f5;" title="Xóa cập nhật này">
                    <i class="fa-solid fa-trash-can"></i>
                  </button>
                </div>
              </div>
              <p style="margin: 0; font-size: 13.5px; color: var(--text-muted); line-height: 1.6;">
                ${$('<div>').text(cf.description).html().replace(/\n/g, '<br>')}
              </p>
            </div>
          `;
          $('#admNewFeaturesContainer').prepend(html);
          $('#formAdminAddFeature')[0].reset();
          $('#boxAdminAddFeature').slideUp(200);
          muopAlert(res.data.message || 'Đã thêm tính năng mới thành công và hiển thị ở đầu trang!', 'success');
        } else {
          muopAlert(res.data ? res.data.message : 'Lỗi thêm tính năng mới!', 'error');
        }
      },
      error: function(xhr, status, error) {
        $btn.prop('disabled', false).html(orig);
        muopAlert(handleAjaxError(xhr, status, error, 'Lỗi kết nối máy chủ khi lưu tính năng!'), 'error');
      }
    });
  });

  $(document).on('click', '.btn-delete-custom-feature', function() {
    const featId = $(this).data('id');
    const $card = $(this).closest('.adm-feature-card');
    if (!featId) return;

    muopConfirm(
      'Bạn có chắc chắn muốn xóa bản ghi tính năng này?',
      function() {
        $.ajax({
          url: muopConfig.ajaxUrl,
          type: 'POST',
          data: {
            action: 'muop_admin_delete_feature_update',
            id: featId,
            nonce: muopConfig.nonce
          },
          success: function(res) {
            if (res.success) {
              $card.slideUp(200, function() { $(this).remove(); });
              muopAlert('Đã xóa tính năng thành công!', 'success');
            } else {
              muopAlert(res.data ? res.data.message : 'Lỗi xóa tính năng!', 'error');
            }
          },
          error: function(xhr, status, error) {
            muopAlert(handleAjaxError(xhr, status, error, 'Lỗi kết nối máy chủ khi xóa nhóm!'), 'error');
          }
        });
      },
      null,
      {
        title: 'Xác Nhận Xóa',
        confirmText: 'Xóa Bản Ghi',
        cancelText: 'Hủy Bỏ',
        isDanger: true
      }
    );
  });

  // =========================================================================
  // 17. NÚT BẤM NỔI CUỘN LÊN ĐẦU TRANG (BACK TO TOP) CHO TOÀN BỘ ADMIN (HÌNH 4/5)
  // =========================================================================
  const $adminBackToTop = $('#adminBackToTop');
  if ($adminBackToTop.length) {
    const handleScrollTopBtn = function() {
      const topOffset = $(window).scrollTop() || $('html').scrollTop() || $('.admin-db-main').scrollTop() || 0;
      if (topOffset > 180) {
        $adminBackToTop.addClass('is-visible');
      } else {
        $adminBackToTop.removeClass('is-visible');
      }
    };

    $(window).on('scroll', handleScrollTopBtn);
    $('.admin-db-main').on('scroll', handleScrollTopBtn);

    $adminBackToTop.on('click', function(e) {
      e.preventDefault();
      $('html, body, .admin-db-main').animate({ scrollTop: 0 }, 350);
    });
  }

  // =========================================================================
  // 18. BỘ ĐIỀU KHIỂN KÉO QUA LẠI / CUỘN NGANG CHO TẤT CẢ CÁC BẢNG DỮ LIỆU
  // =========================================================================
  function initTableScrollControls() {
    $('.db-table-container, .table-responsive').each(function() {
      const $container = $(this);
      const containerEl = this;

      const $table = $container.find('table');
      if (!$table.length) return;

      // Đảm bảo container nằm trong wrapper có position: relative
      let $wrapper = $container.closest('.db-table-scroll-wrapper');
      if (!$wrapper.length) {
        $container.wrap('<div class="db-table-scroll-wrapper" style="position: relative; width: 100%;"></div>');
        $wrapper = $container.closest('.db-table-scroll-wrapper');
      }
      if ($container.attr('id') === 'audioViewStories' && !$('.btn-audio-view[data-view="stories"]').hasClass('active')) {
        $wrapper.hide();
      }

      // Tạo thanh điều khiển trên đầu bảng (Top Toolbar Controller)
      let $controller = $wrapper.find('> .db-table-scroll-controller');
      if (!$controller.length) {
        $controller = $(`
          <div class="db-table-scroll-controller" style="display: none;">
            <div class="db-table-scroll-hint">
              <i class="fa-solid fa-arrows-left-right"></i>
              <span>Kéo bảng hoặc bấm nút để xem đủ các cột 👉</span>
            </div>
            <div class="db-table-scroll-btns">
              <button type="button" class="btn-table-scroll-nav btn-table-scroll-left" title="Cuộn sang trái (◀)" aria-label="Cuộn sang trái">
                <i class="fa-solid fa-arrow-left"></i> <span>Trái</span>
              </button>
              <button type="button" class="btn-table-scroll-nav btn-table-scroll-right" title="Cuộn sang phải (▶)" aria-label="Cuộn sang phải">
                <span>Phải</span> <i class="fa-solid fa-arrow-right"></i>
              </button>
            </div>
          </div>
        `);
        $container.before($controller);
      }

      // Tạo 2 nút bấm nổi hai bên mép bảng (Floating Side Buttons)
      let $btnFloatLeft = $wrapper.find('> .db-table-floating-left');
      let $btnFloatRight = $wrapper.find('> .db-table-floating-right');
      if (!$btnFloatLeft.length) {
        $btnFloatLeft = $(`
          <button type="button" class="db-table-floating-btn db-table-floating-left" title="Cuộn bảng sang trái (◀)" aria-label="Cuộn sang trái">
            <i class="fa-solid fa-chevron-left"></i>
          </button>
        `);
        $wrapper.append($btnFloatLeft);
      }
      if (!$btnFloatRight.length) {
        $btnFloatRight = $(`
          <button type="button" class="db-table-floating-btn db-table-floating-right" title="Cuộn bảng sang phải (▶)" aria-label="Cuộn sang phải">
            <i class="fa-solid fa-chevron-right"></i>
          </button>
        `);
        $wrapper.append($btnFloatRight);
      }

      const $btnLeft = $controller.find('.btn-table-scroll-left');
      const $btnRight = $controller.find('.btn-table-scroll-right');

      function updateNavBtns() {
        if ((!containerEl.offsetParent && containerEl.clientWidth === 0) || $container.is(':hidden') || $container.css('display') === 'none') {
          $controller.hide();
          $btnFloatLeft.removeClass('is-visible');
          $btnFloatRight.removeClass('is-visible');
          return; // Tab hoặc container đang ẩn
        }

        const scrollLeft = containerEl.scrollLeft;
        const maxScroll = containerEl.scrollWidth - containerEl.clientWidth;
        const isOverflow = maxScroll > 6;

        if (isOverflow) {
          $controller.show();
          $btnLeft.prop('disabled', scrollLeft <= 4);
          $btnRight.prop('disabled', scrollLeft >= maxScroll - 4);

          // Nút nổi bên trái
          if (scrollLeft > 8) {
            $btnFloatLeft.addClass('is-visible');
          } else {
            $btnFloatLeft.removeClass('is-visible');
          }

          // Nút nổi bên phải
          if (scrollLeft < maxScroll - 8) {
            $btnFloatRight.addClass('is-visible');
          } else {
            $btnFloatRight.removeClass('is-visible');
          }
        } else {
          $controller.hide();
          $btnFloatLeft.removeClass('is-visible');
          $btnFloatRight.removeClass('is-visible');
        }
      }

      // Gán sự kiện kiểm tra cuộn để kích hoạt từ bên ngoài
      $container.off('check-table-scroll').on('check-table-scroll', updateNavBtns);

      // Gán sự kiện click (chỉ 1 lần)
      if (!$container.data('scroll-events-bound')) {
        $container.data('scroll-events-bound', true);

        // Click nút Trái
        $btnLeft.add($btnFloatLeft).on('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          const step = Math.min(320, containerEl.clientWidth * 0.75);
          containerEl.scrollBy({ left: -step, behavior: 'smooth' });
          setTimeout(updateNavBtns, 300);
        });

        // Click nút Phải
        $btnRight.add($btnFloatRight).on('click', function(e) {
          e.preventDefault();
          e.stopPropagation();
          const step = Math.min(320, containerEl.clientWidth * 0.75);
          containerEl.scrollBy({ left: step, behavior: 'smooth' });
          setTimeout(updateNavBtns, 300);
        });

        $container.on('scroll', updateNavBtns);

        // Cho phép kéo chuột qua lại (Drag to scroll) trên máy tính
        let isDown = false;
        let startX;
        let scrollLeftPos;

        $container.addClass('is-draggable');
        $container.on('mousedown', function(e) {
          if ($(e.target).closest('button, a, input, select, textarea, .dropdown-menu, .story-dropdown-menu').length) return;
          isDown = true;
          $container.addClass('is-dragging');
          startX = e.pageX - containerEl.offsetLeft;
          scrollLeftPos = containerEl.scrollLeft;
        });

        $(document).on('mouseup', function() {
          if (isDown) {
            isDown = false;
            $container.removeClass('is-dragging');
          }
        });

        $container.on('mouseleave', function() {
          if (isDown) {
            isDown = false;
            $container.removeClass('is-dragging');
          }
        });

        $container.on('mousemove', function(e) {
          if (!isDown) return;
          e.preventDefault();
          const x = e.pageX - containerEl.offsetLeft;
          const walk = (x - startX) * 1.5;
          containerEl.scrollLeft = scrollLeftPos - walk;
        });
      }

      updateNavBtns();
    });
  }

  setTimeout(initTableScrollControls, 100);
  setTimeout(initTableScrollControls, 400);

  /* =========================================================================
   * HỆ THỐNG QUẢN LÝ DUNG LƯỢNG (STORAGE) & THÙNG RÁC (TRASH) JAVASCRIPT
   * ========================================================================= */
  let cachedStorageData = null;
  let currentStorageSubTab = 'stories';
  let currentTrashType = 'all';

  // 1. Tải và hiển thị dữ liệu Quản Lý Dung Lượng
  window.loadStorageStats = function(forceRefresh = false) {
    if (forceRefresh) {
      $('#statStorageGrandTotal').html('<i class="fa-solid fa-spinner fa-spin"></i>');
      $('#storageStoriesTbody').html('<tr><td colspan="10" style="text-align:center;padding:30px;color:var(--text-muted);"><i class="fa-solid fa-spinner fa-spin"></i> Đang tính toán lại toàn bộ dung lượng trên hosting...</td></tr>');
    }

    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_get_storage_stats',
        nonce: muopConfig.nonce,
        refresh: forceRefresh ? 1 : 0
      },
      success: function(res) {
        if (res && res.success && res.data) {
          cachedStorageData = res.data;
          renderStorageStats(res.data);
        } else {
          muopAlert((res && res.data && res.data.message) ? res.data.message : 'Không thể tải thống kê dung lượng!', 'error');
        }
      },
      error: function(xhr, status, err) {
        muopAlert(parseAjaxErrorMessage(xhr, status, err, 'Lỗi kết nối máy chủ khi tính dung lượng!'), 'error');
      }
    });
  };

  function renderStorageStats(data) {
    const s = data.stats || {};
    // KPI Cards
    $('#statStorageGrandTotal').text(s.grand_total_formatted || '0 MB');
    $('#statStorageTotalFiles').text('Gồm ' + (s.uploads_files_count || 0) + ' files trên máy chủ');
    $('#badgeSidebarStorage').text(s.grand_total_formatted || 'Dung lượng');

    $('#statStorageAudioTotal').text(s.audio_formatted || '0 MB');
    $('#statStorageAudioCount').text((s.audio_count || 0) + ' files audio (' + (s.audio_percent || 0) + '%)');

    $('#statStorageImageTotal').text(s.image_formatted || '0 MB');
    $('#statStorageImageCount').text((s.image_count || 0) + ' ảnh (' + (s.image_percent || 0) + '%)');

    $('#statStorageDbTextTotal').text(s.text_formatted || '0 MB');
    $('#statStorageDbTextCount').text((s.chapters_count || 0) + ' chương (' + (s.db_formatted || '0 MB') + ' CSDL)');

    // Distribution Bar
    $('#barSegmentAudio').css('width', (s.audio_percent || 0) + '%');
    $('#barSegmentImage').css('width', (s.image_percent || 0) + '%');
    $('#barSegmentDbText').css('width', (s.db_text_percent || 0) + '%');
    $('#barSegmentTrash').css('width', (s.trash_percent || 0) + '%');
    $('#barSegmentOther').css('width', (s.other_percent || 0) + '%');

    // Legend
    $('#legendAudioPct').text((s.audio_percent || 0) + '%');
    $('#legendAudioSize').text(s.audio_formatted || '0 MB');
    $('#legendImagePct').text((s.image_percent || 0) + '%');
    $('#legendImageSize').text(s.image_formatted || '0 MB');
    $('#legendDbTextPct').text((s.db_text_percent || 0) + '%');
    $('#legendDbTextSize').text(s.text_formatted || '0 MB');
    $('#legendTrashPct').text((s.trash_percent || 0) + '%');
    $('#legendTrashSize').text(s.trash_formatted || '0 B');

    // Counts on Sub-tabs
    $('#storageTabStoriesCount').text((data.stories || []).length);
    $('#storageTabAudiosCount').text((data.audios || []).length);
    $('#storageTabImagesCount').text((data.images || []).length);

    // Render active subtab
    filterAndRenderStorageViews();
  }

  function filterAndRenderStorageViews() {
    if (!cachedStorageData) return;
    const query = ($('#storageSearchInput').val() || '').toLowerCase().trim();

    // 1. Stories Subtab
    if (currentStorageSubTab === 'stories') {
      const stories = cachedStorageData.stories || [];
      const filtered = stories.filter(st => {
        if (!query) return true;
        return (st.title || '').toLowerCase().includes(query) || ('' + st.id).includes(query);
      });

      const $tbody = $('#storageStoriesTbody').empty();
      if (filtered.length === 0) {
        $tbody.html('<tr><td colspan="10" style="text-align:center;padding:30px;color:var(--text-muted);"><i class="fa-solid fa-circle-info"></i> Không tìm thấy bộ truyện nào phù hợp!</td></tr>');
      } else {
        filtered.forEach((st, idx) => {
          const coverImg = st.cover_url 
            ? `<img src="${st.cover_url}" alt="Bìa" style="width: 32px; height: 44px; object-fit: cover; border-radius: 4px;" />` 
            : `<div style="width: 32px; height: 44px; background: #e2e8f0; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 14px; color: #94a3b8;"><i class="fa-solid fa-book"></i></div>`;

          const rowHtml = `
            <tr>
              <td style="text-align: center; font-weight: 600; color: #64748b;">${idx + 1}</td>
              <td style="text-align: center;">${coverImg}</td>
              <td>
                <div style="font-weight: 700; color: var(--text-color);">${st.title}</div>
                <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">ID: #${st.id} • ${st.progress === 'hoan_thanh' ? '<span style="color:#10b981;">Full</span>' : '<span style="color:#0284c7;">Đang ra</span>'}</div>
              </td>
              <td style="text-align: center; font-weight: 600;">${st.chapters_count} chương</td>
              <td style="text-align: center; color: #8b5cf6; font-weight: 600;">${st.cover_formatted}</td>
              <td style="text-align: center; color: #16a34a; font-weight: 600;">${st.text_formatted}</td>
              <td style="text-align: center; color: #0891b2; font-weight: 600;">
                ${st.audio_formatted}
                ${st.audio_count > 0 ? `<div style="font-size: 10.5px; color: #0891b2;">(${st.audio_count} chương audio)</div>` : ''}
              </td>
              <td style="text-align: center;">
                <span class="badge" style="background: #e0f2fe; color: #0284c7; font-weight: 800; font-family: monospace; font-size: 12.5px; padding: 4px 8px;">
                  ${st.total_formatted}
                </span>
              </td>
              <td style="text-align: center; font-size: 12px; color: var(--text-muted);">${st.percent_web}%</td>
              <td style="text-align: center;">
                <div style="display: flex; gap: 6px; justify-content: center;">
                  <button type="button" class="btn btn-outline btn-xs btn-open-story-storage-detail" data-story-id="${st.id}" style="color: #0284c7; border-color: #bae6fd;" title="Xem chi tiết dung lượng từng chương">
                    <i class="fa-solid fa-list-check"></i> Từng chương
                  </button>
                  <button type="button" class="btn btn-outline btn-xs btn-trash-story-item" data-story-id="${st.id}" data-story-title="${st.title.replace(/"/g, '&quot;')}" style="color: #ef4444; border-color: #fca5a5;" title="Chuyển truyện vào Thùng rác (lưu giữ 15 ngày)">
                    <i class="fa-solid fa-trash-can"></i> Xóa
                  </button>
                </div>
              </td>
            </tr>
          `;
          $tbody.append(rowHtml);
        });
      }
    }

    // 2. Audios Subtab
    else if (currentStorageSubTab === 'audios') {
      const audios = cachedStorageData.audios || [];
      const filtered = audios.filter(a => {
        if (!query) return true;
        return (a.filename || '').toLowerCase().includes(query);
      });

      const $tbody = $('#storageAudiosTbody').empty();
      if (filtered.length === 0) {
        $tbody.html('<tr><td colspan="7" style="text-align:center;padding:30px;color:var(--text-muted);"><i class="fa-solid fa-circle-info"></i> Không tìm thấy file audio nào!</td></tr>');
      } else {
        filtered.forEach((a, idx) => {
          const rowHtml = `
            <tr>
              <td style="text-align: center; font-weight: 600; color: #64748b;">${idx + 1}</td>
              <td>
                <div style="font-weight: 600; color: var(--text-color); font-family: monospace; word-break: break-all;">${a.filename}</div>
              </td>
              <td style="text-align: center;">
                <span class="badge" style="background: #ecfeff; color: #0891b2; font-size: 11px;">${a.type_label}</span>
              </td>
              <td style="text-align: center;">
                <span class="badge" style="background: #f0fdf4; color: #16a34a; font-weight: 700; font-family: monospace; font-size: 12px;">${a.size_formatted}</span>
              </td>
              <td style="text-align: center; font-size: 12px; color: var(--text-muted);">${a.modified}</td>
              <td style="text-align: center;">
                <audio controls preload="none" style="height: 32px; width: 220px; max-width: 100%;">
                  <source src="${a.url}" type="audio/mpeg">
                </audio>
              </td>
              <td style="text-align: center;">
                <button type="button" class="btn btn-outline btn-xs btn-trash-file-item" data-file-path="${a.path.replace(/"/g, '&quot;')}" data-file-name="${a.filename.replace(/"/g, '&quot;')}" data-type="audio" style="color: #ef4444; border-color: #fca5a5;" title="Chuyển file này vào Thùng rác (lưu 15 ngày)">
                  <i class="fa-solid fa-trash-can"></i> Xóa
                </button>
              </td>
            </tr>
          `;
          $tbody.append(rowHtml);
        });
      }
    }

    // 3. Images Subtab
    else if (currentStorageSubTab === 'images') {
      const images = cachedStorageData.images || [];
      const filtered = images.filter(img => {
        if (!query) return true;
        return (img.filename || '').toLowerCase().includes(query);
      });

      const $tbody = $('#storageImagesTbody').empty();
      if (filtered.length === 0) {
        $tbody.html('<tr><td colspan="6" style="text-align:center;padding:30px;color:var(--text-muted);"><i class="fa-solid fa-circle-info"></i> Không tìm thấy hình ảnh nào!</td></tr>');
      } else {
        filtered.forEach((img, idx) => {
          const rowHtml = `
            <tr>
              <td style="text-align: center; font-weight: 600; color: #64748b;">${idx + 1}</td>
              <td style="text-align: center;">
                <a href="${img.url}" target="_blank">
                  <img src="${img.url}" alt="Preview" style="width: 44px; height: 58px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border-color);" />
                </a>
              </td>
              <td>
                <div style="font-weight: 600; color: var(--text-color); font-family: monospace; word-break: break-all;">${img.filename}</div>
              </td>
              <td style="text-align: center;">
                <span class="badge" style="background: #f5f3ff; color: #8b5cf6; font-weight: 700; font-family: monospace; font-size: 12px;">${img.size_formatted}</span>
              </td>
              <td style="text-align: center; font-size: 12px; color: var(--text-muted);">${img.modified}</td>
              <td style="text-align: center;">
                <div style="display: flex; gap: 6px; justify-content: center;">
                  <a href="${img.url}" target="_blank" class="btn btn-outline btn-xs" style="color: #0284c7; border-color: #bae6fd;">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Xem ảnh
                  </a>
                  <button type="button" class="btn btn-outline btn-xs btn-trash-file-item" data-file-path="${img.path.replace(/"/g, '&quot;')}" data-file-name="${img.filename.replace(/"/g, '&quot;')}" data-type="image" style="color: #ef4444; border-color: #fca5a5;" title="Chuyển ảnh này vào Thùng rác (lưu 15 ngày)">
                    <i class="fa-solid fa-trash-can"></i> Xóa
                  </button>
                </div>
              </td>
            </tr>
          `;
          $tbody.append(rowHtml);
        });
      }
    }
  }

  // Switch Storage Sub-tabs
  $('#storageSubTabPills .btn-story-filter-pill').on('click', function() {
    $('#storageSubTabPills .btn-story-filter-pill').removeClass('active');
    $(this).addClass('active');
    currentStorageSubTab = $(this).data('subtab');

    $('.storage-subview').hide();
    if (currentStorageSubTab === 'stories') $('#storageViewStories').show();
    else if (currentStorageSubTab === 'audios') $('#storageViewAudios').show();
    else if (currentStorageSubTab === 'images') $('#storageViewImages').show();

    filterAndRenderStorageViews();
  });

  // Search in Storage
  $('#storageSearchInput').on('input', function() {
    filterAndRenderStorageViews();
  });

  // Refresh Storage Stats Button
  $('#btnRefreshStorageStats').on('click', function() {
    loadStorageStats(true);
  });

  // Xóa Ổ Đĩa Đệm (Cache & Temp)
  $('#btnClearDiskCache').on('click', function() {
    const $btn = $(this);
    muopConfirm(
      'Hệ thống sẽ quét và dọn sạch toàn bộ file tạm trong thư mục tmp, bộ nhớ đệm cache hệ thống và các transient hết hạn trong CSDL để giải phóng dung lượng ổ đĩa. Bạn có muốn tiếp tục?',
      function() {
        const origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang xóa đệm...');

        $.ajax({
          url: (typeof muopConfig !== 'undefined' && muopConfig.ajaxUrl) ? muopConfig.ajaxUrl : '/wp-admin/admin-ajax.php',
          type: 'POST',
          data: {
            action: 'muop_admin_clear_disk_cache',
            nonce: (typeof muopConfig !== 'undefined' && muopConfig.nonce) ? muopConfig.nonce : ''
          },
          success: function(res) {
            $btn.prop('disabled', false).html(origHtml);
            if (typeof res === 'string') { try { res = JSON.parse(res); } catch(e) {} }
            if (res && res.success && res.data) {
              muopAlert(res.data.message || 'Đã dọn sạch ổ đĩa đệm thành công!', 'success');
              loadStorageStats(true);
            } else {
              muopAlert((res && res.data && res.data.message) || 'Có lỗi khi xóa bộ nhớ đệm!', 'error');
            }
          },
          error: function() {
            $btn.prop('disabled', false).html(origHtml);
            muopAlert('Lỗi kết nối khi dọn dẹp bộ nhớ đệm!', 'error');
          }
        });
      },
      null,
      {
        title: 'Xóa Ổ Đĩa Đệm (Cache & Temp)',
        confirmText: 'Dọn dẹp ngay',
        cancelText: 'Hủy'
      }
    );
  });

  // Dọn Thumbnail Thừa
  $('#btnCleanUnusedThumbnails').on('click', function() {
    const $btn = $(this);
    muopConfirm(
      'Hệ thống sẽ quét thư mục uploads và xóa các file ảnh thumbnail kích thước thừa tự sinh (1536x, 2048x, -scaled...). Ảnh gốc và ảnh bìa hiển thị trên web vẫn được bảo toàn nguyên vẹn. Bạn có muốn dọn dẹp để giảm số lượng ảnh?',
      function() {
        const origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang dọn thumbnail...');

        $.ajax({
          url: (typeof muopConfig !== 'undefined' && muopConfig.ajaxUrl) ? muopConfig.ajaxUrl : '/wp-admin/admin-ajax.php',
          type: 'POST',
          data: {
            action: 'muop_admin_clean_unused_thumbnails',
            nonce: (typeof muopConfig !== 'undefined' && muopConfig.nonce) ? muopConfig.nonce : ''
          },
          success: function(res) {
            $btn.prop('disabled', false).html(origHtml);
            if (typeof res === 'string') { try { res = JSON.parse(res); } catch(e) {} }
            if (res && res.success && res.data) {
              muopAlert(res.data.message || 'Đã dọn dẹp ảnh thumbnail thừa thành công!', 'success');
              loadStorageStats(true);
            } else {
              muopAlert((res && res.data && res.data.message) || 'Có lỗi khi dọn thumbnail!', 'error');
            }
          },
          error: function() {
            $btn.prop('disabled', false).html(origHtml);
            muopAlert('Lỗi kết nối khi dọn dẹp thumbnail!', 'error');
          }
        });
      },
      null,
      {
        title: 'Dọn Dẹp Ảnh Thumbnail Thừa',
        confirmText: 'Bắt đầu dọn dẹp',
        cancelText: 'Hủy'
      }
    );
  });

  // Nén Ảnh Sang WebP
  $('#btnOptimizeImagesWebp').on('click', function() {
    const $btn = $(this);
    muopConfirm(
      'Hệ thống sẽ quét các ảnh bìa JPG/PNG trong thư mục uploads và chuyển đổi sang định dạng WebP siêu nhẹ (tiết kiệm 60-80% dung lượng mà giữ nguyên độ nét). Bạn có muốn thực hiện?',
      function() {
        const origHtml = $btn.html();
        $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang nén WebP...');

        $.ajax({
          url: (typeof muopConfig !== 'undefined' && muopConfig.ajaxUrl) ? muopConfig.ajaxUrl : '/wp-admin/admin-ajax.php',
          type: 'POST',
          data: {
            action: 'muop_admin_optimize_images_webp',
            nonce: (typeof muopConfig !== 'undefined' && muopConfig.nonce) ? muopConfig.nonce : ''
          },
          success: function(res) {
            $btn.prop('disabled', false).html(origHtml);
            if (typeof res === 'string') { try { res = JSON.parse(res); } catch(e) {} }
            if (res && res.success && res.data) {
              muopAlert(res.data.message || 'Đã nén tối ưu ảnh sang WebP thành công!', 'success');
              loadStorageStats(true);
            } else {
              muopAlert((res && res.data && res.data.message) || 'Có lỗi khi nén ảnh WebP!', 'error');
            }
          },
          error: function() {
            $btn.prop('disabled', false).html(origHtml);
            muopAlert('Lỗi kết nối khi nén ảnh WebP!', 'error');
          }
        });
      },
      null,
      {
        title: 'Nén Ảnh Bìa Sang WebP',
        confirmText: 'Bắt đầu nén',
        cancelText: 'Hủy'
      }
    );
  });

  // Compress All Audio from Storage Button
  $('#btnCompressAllAudioFromStorage').on('click', function() {
    $('#btnCompressAllAudio').trigger('click');
  });

  // 2. Xem chi tiết dung lượng từng chương của một bộ truyện
  window.muopOpenStoryStorageDetail = function(storyId) {
    if (!storyId) return;
    $('#modalStoryChaptersStorage').css('display', 'flex');
    $('#modalStorageStoryTitle').text('Đang tải dữ liệu...');
    $('#modalStorageCoverSize').text('--');
    $('#modalStorageTextSize').text('--');
    $('#modalStorageAudioSize').text('--');
    $('#modalStorageGrandTotal').text('--');
    $('#modalStoryChaptersStorageTbody').html('<tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-muted);"><i class="fa-solid fa-spinner fa-spin"></i> Đang tính toán chi tiết dung lượng từng chương...</td></tr>');

    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_get_story_chapters_storage',
        nonce: muopConfig.nonce,
        story_id: storyId
      },
      success: function(res) {
        if (res && res.success && res.data) {
          const d = res.data;
          $('#modalStorageStoryTitle').text(d.story_title);
          if (d.cover_url) $('#modalStorageStoryCover').attr('src', d.cover_url).show();
          else $('#modalStorageStoryCover').hide();

          $('#modalStorageCoverSize').text(d.cover_formatted);
          $('#modalStorageTextSize').text(d.total_text_formatted);
          $('#modalStorageAudioSize').text(d.total_audio_formatted);
          $('#modalStorageGrandTotal').text(d.grand_total_formatted);

          const $tbody = $('#modalStoryChaptersStorageTbody').empty();
          const chaps = d.chapters || [];
          if (chaps.length === 0) {
            $tbody.html('<tr><td colspan="8" style="text-align:center;padding:30px;color:var(--text-muted);"><i class="fa-solid fa-circle-info"></i> Truyện này chưa có chương nào!</td></tr>');
          } else {
            chaps.forEach(ch => {
              const audioPlayer = ch.has_audio 
                ? `<audio controls preload="none" style="height: 30px; width: 170px;"><source src="${ch.audio_url}" type="audio/mpeg"></audio>`
                : `<span style="color: var(--text-muted); font-size: 11px;">Chưa có audio</span>`;

              const rowHtml = `
                <tr>
                  <td style="text-align: center; font-weight: 700;">Chương ${ch.number}</td>
                  <td><strong>${ch.title}</strong></td>
                  <td style="text-align: center;"><span class="badge badge-green" style="font-size: 11px;">${ch.words.toLocaleString('vi-VN')} từ</span></td>
                  <td style="text-align: center; color: #16a34a; font-weight: 600;">${ch.text_formatted}</td>
                  <td style="text-align: center; color: #0891b2; font-weight: 600;">${ch.audio_formatted}</td>
                  <td style="text-align: center;">
                    <span class="badge" style="background: #e0f2fe; color: #0284c7; font-weight: 800; font-family: monospace; font-size: 12px;">
                      ${ch.total_formatted}
                    </span>
                  </td>
                  <td style="text-align: center;">${audioPlayer}</td>
                  <td style="text-align: center;">
                    <button type="button" class="btn btn-outline btn-xs btn-trash-chapter-from-modal" data-chapter-id="${ch.id}" data-chapter-title="Chương ${ch.number}: ${ch.title.replace(/"/g, '&quot;')}" style="color: #ef4444; border-color: #fca5a5;" title="Chuyển chương này vào Thùng rác (lưu 15 ngày)">
                      <i class="fa-solid fa-trash-can"></i> Xóa
                    </button>
                  </td>
                </tr>
              `;
              $tbody.append(rowHtml);
            });
          }
        } else {
          muopAlert((res && res.data && res.data.message) ? res.data.message : 'Lỗi tải dung lượng chương!', 'error');
        }
      },
      error: function(xhr, status, err) {
        muopAlert(parseAjaxErrorMessage(xhr, status, err, 'Lỗi kết nối máy chủ!'), 'error');
      }
    });
  };

  // Click open story storage modal
  $(document).on('click', '.btn-open-story-storage-quick, .btn-open-story-storage-detail', function() {
    const storyId = $(this).data('story-id');
    muopOpenStoryStorageDetail(storyId);
  });

  // Close story storage modal
  $(document).on('click', '.btn-close-modal-storage, #modalStoryChaptersStorage', function(e) {
    if (e.target === this || $(this).hasClass('btn-close-modal-storage') || $(this).parents('.btn-close-modal-storage').length) {
      $('#modalStoryChaptersStorage').hide();
    }
  });

  // 3. TẢI VÀ QUẢN LÝ THÙNG RÁC (TRASH 15 NGÀY)
  window.loadTrashList = function() {
    const q = ($('#trashSearchInput').val() || '').trim();
    $('#trashListTbody').html('<tr><td colspan="7" style="text-align:center;padding:30px;color:var(--text-muted);"><i class="fa-solid fa-spinner fa-spin"></i> Đang tải danh sách mục trong thùng rác...</td></tr>');

    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_get_trash_list',
        nonce: muopConfig.nonce,
        type: currentTrashType,
        search: q
      },
      success: function(res) {
        if (res && res.success && res.data) {
          const d = res.data;
          $('#statTrashCount').text((d.count || 0) + ' mục');
          $('#statTrashSize').text(d.total_bytes_formatted || '0 B');

          if (d.count > 0) {
            $('#badgeSidebarTrash').text(d.count).show();
          } else {
            $('#badgeSidebarTrash').text('15 ngày');
          }

          const $tbody = $('#trashListTbody').empty();
          const items = d.items || [];
          if (items.length === 0) {
            $tbody.html(`
              <tr>
                <td colspan="7" style="text-align: center; padding: 40px; color: var(--text-muted);">
                  <i class="fa-solid fa-trash-can" style="font-size: 28px; opacity: 0.35; margin-bottom: 8px; display: block;"></i>
                  Thùng rác hiện đang trống. Mọi mục đã xóa sẽ xuất hiện tại đây và được lưu trong 15 ngày!
                </td>
              </tr>
            `);
          } else {
            items.forEach((it, idx) => {
              let typeBadge = '';
              let typeIcon = '';
              if (it.item_type === 'story') {
                typeBadge = '<span class="badge" style="background:#e0f2fe; color:#0284c7;"><i class="fa-solid fa-book"></i> Truyện</span>';
              } else if (it.item_type === 'chapter') {
                typeBadge = '<span class="badge" style="background:#f0fdf4; color:#16a34a;"><i class="fa-solid fa-file-lines"></i> Chương</span>';
              } else if (it.item_type === 'audio') {
                typeBadge = '<span class="badge" style="background:#ecfeff; color:#0891b2;"><i class="fa-solid fa-headphones"></i> Audio</span>';
              } else if (it.item_type === 'image') {
                typeBadge = '<span class="badge" style="background:#f5f3ff; color:#8b5cf6;"><i class="fa-solid fa-image"></i> Ảnh</span>';
              } else {
                typeBadge = '<span class="badge badge-secondary">Khác</span>';
              }

              const expireBadge = it.is_expiring_soon
                ? `<span class="badge" style="background: #fee2e2; color: #dc2626; font-weight: 700;"><i class="fa-solid fa-triangle-exclamation"></i> Sắp xóa (còn ${it.days_left} ngày)</span>`
                : `<span class="badge" style="background: #fef3c7; color: #d97706; font-weight: 700;"><i class="fa-solid fa-clock"></i> Còn ${it.days_left} ngày (${it.hours_left} giờ)</span>`;

              const rowHtml = `
                <tr>
                  <td style="text-align: center; font-weight: 600; color: #64748b;">${idx + 1}</td>
                  <td>
                    <div style="font-weight: 700; color: var(--text-color);">${it.item_name}</div>
                    <div style="font-size: 11px; color: var(--text-muted); margin-top: 2px;">Tự động xóa vĩnh viễn lúc: ${it.expires_at}</div>
                  </td>
                  <td style="text-align: center;">${typeBadge}</td>
                  <td style="text-align: center;">
                    <span class="badge" style="background: #f1f5f9; color: #334155; font-family: monospace; font-size: 12px; font-weight: 700;">
                      ${it.item_size_formatted}
                    </span>
                  </td>
                  <td style="text-align: center; font-size: 12px; color: var(--text-muted);">
                    <div>${it.deleted_at}</div>
                    <div style="font-size: 11px;">Bởi: ${it.deleted_by_name}</div>
                  </td>
                  <td style="text-align: center;">${expireBadge}</td>
                  <td style="text-align: center;">
                    <div style="display: flex; gap: 6px; justify-content: center;">
                      <button type="button" class="btn btn-outline btn-xs btn-restore-trash-item" data-trash-id="${it.id}" data-item-name="${it.item_name.replace(/"/g, '&quot;')}" style="color: #16a34a; border-color: #86efac; font-weight: 700;" title="Khôi phục lại mục này">
                        <i class="fa-solid fa-rotate-left"></i> Khôi phục
                      </button>
                      <button type="button" class="btn btn-outline btn-xs btn-purge-trash-item" data-trash-id="${it.id}" data-item-name="${it.item_name.replace(/"/g, '&quot;')}" style="color: #dc2626; border-color: #fca5a5; font-weight: 700;" title="Xóa vĩnh viễn ngay lập tức khỏi máy chủ">
                        <i class="fa-solid fa-trash-can"></i> Xóa vĩnh viễn
                      </button>
                    </div>
                  </td>
                </tr>
              `;
              $tbody.append(rowHtml);
            });
          }
        }
      },
      error: function(xhr, status, err) {
        muopAlert(parseAjaxErrorMessage(xhr, status, err, 'Lỗi kết nối khi tải danh sách thùng rác!'), 'error');
      }
    });
  };

  // Filter Pills for Trash
  $('#trashFilterPills .btn-story-filter-pill').on('click', function() {
    $('#trashFilterPills .btn-story-filter-pill').removeClass('active');
    $(this).addClass('active');
    currentTrashType = $(this).data('trash-type');
    loadTrashList();
  });

  // Search in Trash
  let trashSearchTimer = null;
  $('#trashSearchInput').on('input', function() {
    clearTimeout(trashSearchTimer);
    trashSearchTimer = setTimeout(function() {
      loadTrashList();
    }, 300);
  });

  // Refresh Trash List
  $('#btnRefreshTrashList').on('click', function() {
    loadTrashList();
  });

  // Restore Item from Trash
  $(document).on('click', '.btn-restore-trash-item', function() {
    const trashId = $(this).data('trash-id');
    const name = $(this).data('item-name') || 'Mục này';
    const $btn = $(this);

    muopConfirm(`Bạn có chắc chắn muốn khôi phục "${name}" trở lại hoạt động bình thường không?`, function() {
      $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i>');
      $.ajax({
        url: muopConfig.ajaxUrl,
        type: 'POST',
        data: {
          action: 'muop_restore_trash_item',
          nonce: muopConfig.nonce,
          trash_id: trashId
        },
        success: function(res) {
          if (res && res.success) {
            muopAlert(res.data.message || 'Đã khôi phục thành công!', 'success');
            loadTrashList();
            if (cachedStorageData) loadStorageStats(true);
          } else {
            muopAlert((res && res.data && res.data.message) ? res.data.message : 'Không thể khôi phục!', 'error');
            $btn.prop('disabled', false).html('<i class="fa-solid fa-rotate-left"></i> Khôi phục');
          }
        },
        error: function(xhr, status, err) {
          muopAlert(parseAjaxErrorMessage(xhr, status, err, 'Lỗi kết nối máy chủ!'), 'error');
          $btn.prop('disabled', false).html('<i class="fa-solid fa-rotate-left"></i> Khôi phục');
        }
      });
    }, null, { confirmText: 'Khôi phục ngay' });
  });

  // Purge Single Item from Trash Permanently
  $(document).on('click', '.btn-purge-trash-item', function() {
    const trashId = $(this).data('trash-id');
    const name = $(this).data('item-name') || 'mục này';
    const $btn = $(this);

    muopConfirm(`CẢNH BÁO: Bạn có chắc chắn muốn XÓA VĨNH VIỄN "${name}" không? File và dữ liệu sẽ bị xóa triệt để khỏi máy chủ và KHÔNG THỂ KHÔI PHỤC!`, function() {
      $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i>');
      $.ajax({
        url: muopConfig.ajaxUrl,
        type: 'POST',
        data: {
          action: 'muop_purge_trash_item',
          nonce: muopConfig.nonce,
          trash_id: trashId
        },
        success: function(res) {
          if (res && res.success) {
            muopAlert(res.data.message || 'Đã xóa vĩnh viễn!', 'success');
            loadTrashList();
            if (cachedStorageData) loadStorageStats(true);
          } else {
            muopAlert((res && res.data && res.data.message) ? res.data.message : 'Không thể xóa vĩnh viễn!', 'error');
            $btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Xóa vĩnh viễn');
          }
        },
        error: function(xhr, status, err) {
          muopAlert(parseAjaxErrorMessage(xhr, status, err, 'Lỗi kết nối máy chủ!'), 'error');
          $btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Xóa vĩnh viễn');
        }
      });
    }, null, { isDanger: true, confirmText: 'Xóa vĩnh viễn' });
  });

  // Empty Trash (Xóa Tất Cả Vĩnh Viễn)
  $('#btnEmptyAllTrash').on('click', function() {
    muopConfirm('CẢNH BÁO NGUY HIỂM: Bạn có chắc chắn muốn XÓA VĨNH VIỄN TOÀN BỘ các mục đang nằm trong Thùng rác không? Toàn bộ file và dữ liệu sẽ bị xóa sạch khỏi hosting và không thể hoàn tác!', function() {
      const $btn = $('#btnEmptyAllTrash');
      $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Đang dọn sạch...');
      $.ajax({
        url: muopConfig.ajaxUrl,
        type: 'POST',
        data: {
          action: 'muop_empty_trash',
          nonce: muopConfig.nonce
        },
        success: function(res) {
          $btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Dọn Sạch Thùng Rác (Xóa Tất Cả)');
          if (res && res.success) {
            muopAlert(res.data.message || 'Đã dọn sạch thùng rác thành công!', 'success');
            loadTrashList();
            if (cachedStorageData) loadStorageStats(true);
          } else {
            muopAlert((res && res.data && res.data.message) ? res.data.message : 'Không thể dọn sạch thùng rác!', 'error');
          }
        },
        error: function(xhr, status, err) {
          $btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Dọn Sạch Thùng Rác (Xóa Tất Cả)');
          muopAlert(parseAjaxErrorMessage(xhr, status, err, 'Lỗi kết nối máy chủ!'), 'error');
        }
      });
    }, null, { isDanger: true, confirmText: 'Xác nhận xóa tất cả' });
  });

  // Trash Story from Storage table
  $(document).on('click', '.btn-trash-story-item', function() {
    const storyId = $(this).data('story-id');
    const title = $(this).data('story-title') || 'Bộ truyện này';
    const $btn = $(this);

    muopConfirm(`Bạn có chắc chắn muốn chuyển bộ truyện "${title}" vào Thùng rác không? Truyện và toàn bộ chương sẽ nằm trong Thùng rác 15 ngày trước khi tự động xóa vĩnh viễn.`, function() {
      $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i>');
      $.ajax({
        url: muopConfig.ajaxUrl,
        type: 'POST',
        data: {
          action: 'muop_delete_story',
          nonce: muopConfig.nonce,
          story_id: storyId
        },
        success: function(res) {
          if (res && res.success) {
            muopAlert(res.data.message || 'Đã chuyển vào Thùng rác!', 'success');
            loadStorageStats(true);
            loadTrashList();
          } else {
            muopAlert((res && res.data && res.data.message) ? res.data.message : 'Lỗi khi chuyển vào thùng rác!', 'error');
            $btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Xóa');
          }
        },
        error: function(xhr, status, err) {
          muopAlert(parseAjaxErrorMessage(xhr, status, err, 'Lỗi kết nối máy chủ!'), 'error');
          $btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Xóa');
        }
      });
    }, null, { isDanger: true, confirmText: 'Chuyển vào thùng rác' });
  });

  // Trash Chapter from Modal
  $(document).on('click', '.btn-trash-chapter-from-modal', function() {
    const chapId = $(this).data('chapter-id');
    const title = $(this).data('chapter-title') || 'Chương này';
    const $btn = $(this);

    muopConfirm(`Bạn có chắc chắn muốn chuyển "${title}" vào Thùng rác không?`, function() {
      $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i>');
      $.ajax({
        url: muopConfig.ajaxUrl,
        type: 'POST',
        data: {
          action: 'muop_delete_chapter',
          nonce: muopConfig.nonce,
          chapter_id: chapId
        },
        success: function(res) {
          if (res && res.success) {
            muopAlert(res.data.message || 'Đã chuyển chương vào Thùng rác!', 'success');
            $btn.closest('tr').fadeOut(300, function() { $(this).remove(); });
            loadStorageStats(true);
            loadTrashList();
          } else {
            muopAlert((res && res.data && res.data.message) ? res.data.message : 'Lỗi khi xóa chương!', 'error');
            $btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Xóa');
          }
        },
        error: function(xhr, status, err) {
          muopAlert(parseAjaxErrorMessage(xhr, status, err, 'Lỗi kết nối máy chủ!'), 'error');
          $btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Xóa');
        }
      });
    }, null, { isDanger: true, confirmText: 'Chuyển vào thùng rác' });
  });

  // Trash File (Audio / Image) from Storage
  $(document).on('click', '.btn-trash-file-item', function() {
    const filePath = $(this).data('file-path');
    const fileName = $(this).data('file-name') || 'File này';
    const type = $(this).data('type') || 'audio';
    const $btn = $(this);

    muopConfirm(`Bạn có chắc chắn muốn chuyển file "${fileName}" vào Thùng rác không? File sẽ được lưu giữ 15 ngày tại Thùng rác.`, function() {
      $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i>');
      $.ajax({
        url: muopConfig.ajaxUrl,
        type: 'POST',
        data: {
          action: 'muop_trash_file',
          nonce: muopConfig.nonce,
          file_path: filePath,
          type: type
        },
        success: function(res) {
          if (res && res.success) {
            muopAlert(res.data.message || 'Đã chuyển file vào Thùng rác!', 'success');
            $btn.closest('tr').fadeOut(300, function() { $(this).remove(); });
            loadStorageStats(true);
            loadTrashList();
          } else {
            muopAlert((res && res.data && res.data.message) ? res.data.message : 'Không thể chuyển file vào Thùng rác!', 'error');
            $btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Xóa');
          }
        },
        error: function(xhr, status, err) {
          muopAlert(parseAjaxErrorMessage(xhr, status, err, 'Lỗi kết nối máy chủ!'), 'error');
          $btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Xóa');
        }
      });
    }, null, { isDanger: true, confirmText: 'Chuyển vào thùng rác' });
  });

  // Tự động kiểm tra số lượng thùng rác khi vào trang admin
  setTimeout(function() {
    loadTrashList();
  }, 1000);

  $(window).on('resize', function() {
    initTableScrollControls();
    $('.db-table-container, .table-responsive').trigger('check-table-scroll');
  });

  // =========================================================================
  // HELPER: ESCAPE HTML AN TOÀN CHO CÁC BẢNG THỐNG KÊ (HÌNH 1 & HÌNH 2)
  // =========================================================================
  function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  // =========================================================================
  // JAVASCRIPT: THỐNG KÊ LƯỢT CLICK THEO NGÀY (HÌNH 1: CHI TIẾT 3 LINK & LỊCH SỬ)
  // =========================================================================
  let currentAffDailyDate = 'today';

  function loadAffiliateDailyStats(date) {
    date = date || currentAffDailyDate || 'today';
    currentAffDailyDate = date;

    const $body = $('#affiliateDailyHistoryBody');
    $body.html('<tr><td colspan="9" style="text-align: center; padding: 25px; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin" style="margin-right: 6px; color: var(--primary-green);"></i>Đang tải dữ liệu thống kê click...</td></tr>');

    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_get_affiliate_daily_stats',
        date: date,
        nonce: muopConfig.nonce
      },
      success: function(res) {
        if (!res || !res.success || !res.data) {
          $body.html('<tr><td colspan="9" style="text-align: center; padding: 20px; color: #dc2626;"><i class="fa-solid fa-circle-exclamation"></i> Có lỗi khi tải dữ liệu! Vui lòng thử lại.</td></tr>');
          return;
        }

        const d = res.data;
        const sum = d.summary || {};
        const history = d.history || [];

        // 1. Cập nhật nhãn và 4 thẻ KPI
        $('#affDailySelectedDateLabel').text(d.date_label || 'Hôm nay');
        if (d.selected_date && d.date_type === 'single') {
          $('#affiliateDailyDatePicker').val(d.selected_date);
        }

        $('#statAffDailyTotal').text(Number(sum.total_clicks || 0).toLocaleString());
        $('#statAffDailyShopee1').text(Number(sum.shopee_1_clicks || 0).toLocaleString());
        $('#statAffDailyShopee1Pct').text((sum.shopee_1_pct || 0) + '%');
        $('#statAffDailyShopee2').text(Number(sum.shopee_2_clicks || 0).toLocaleString());
        $('#statAffDailyShopee2Pct').text((sum.shopee_2_pct || 0) + '%');
        $('#statAffDailyTikTok').text(Number(sum.tiktok_clicks || 0).toLocaleString());
        $('#statAffDailyTikTokPct').text((sum.tiktok_pct || 0) + '%');

        // 2. Render bảng lịch sử các ngày trước đó
        if (!history.length) {
          $body.html('<tr><td colspan="9" style="text-align: center; padding: 25px; color: var(--text-muted);"><i class="fa-solid fa-inbox"></i> Chưa có dữ liệu click nào được ghi nhận.</td></tr>');
          return;
        }

        let rowsHtml = '';
        history.forEach(function(item) {
          const isSelected = (item.date === d.selected_date && d.date_type === 'single');
          const rowBg = isSelected ? 'style="background: #f0fdf4; font-weight: 600;"' : '';
          const tagBadge = item.day_tag === 'Hôm nay' 
            ? '<span class="badge" style="background: #dcfce7; color: #15803d; font-size: 11px;">Hôm nay</span>'
            : (item.day_tag === 'Hôm qua' 
                ? '<span class="badge" style="background: #e0f2fe; color: #0369a1; font-size: 11px;">Hôm qua</span>'
                : (item.day_tag === 'Hôm kia' 
                    ? '<span class="badge" style="background: #f3e8ff; color: #7e22ce; font-size: 11px;">Hôm kia</span>'
                    : '<span style="color: var(--text-muted); font-size: 12px;">' + escapeHtml(item.day_tag) + '</span>'));

          rowsHtml += '<tr ' + rowBg + '>' +
            '<td><strong style="color: var(--text-color);">' + escapeHtml(item.date_formatted) + '</strong></td>' +
            '<td>' + tagBadge + '</td>' +
            '<td style="text-align: center;"><span class="badge" style="background: #e0f2fe; color: #0284c7; font-size: 13px; font-weight: 800; padding: 4px 10px;">' + Number(item.total_clicks || 0).toLocaleString() + '</span></td>' +
            '<td style="text-align: center;"><span style="color: #D84315; font-weight: 700;">' + Number(item.shopee_1 || 0).toLocaleString() + '</span></td>' +
            '<td style="text-align: center;"><span style="color: #E65100; font-weight: 700;">' + Number(item.shopee_2 || 0).toLocaleString() + '</span></td>' +
            '<td style="text-align: center;"><span style="color: #4A148C; font-weight: 700;">' + Number(item.tiktok || 0).toLocaleString() + '</span></td>' +
            '<td style="text-align: center;"><span style="color: var(--text-muted); font-size: 12px;"><i class="fa-solid fa-users"></i> ' + (item.unique_ips || 0) + '</span></td>' +
            '<td style="text-align: center; font-size: 12px; color: var(--text-muted);">' + escapeHtml(item.last_time || '--') + '</td>' +
            '<td style="text-align: center;">' +
              '<button type="button" class="btn btn-outline btn-sm btn-aff-view-date" data-date="' + escapeHtml(item.date) + '" style="font-size: 11.5px; padding: 3px 8px; border-radius: 4px;">' +
                '<i class="fa-solid fa-eye"></i> Xem ngày này' +
              '</button>' +
            '</td>' +
          '</tr>';
        });

        $body.html(rowsHtml);
      },
      error: function(xhr, status, err) {
        $body.html('<tr><td colspan="9" style="text-align: center; padding: 20px; color: #dc2626;"><i class="fa-solid fa-circle-exclamation"></i> Lỗi kết nối máy chủ khi lấy dữ liệu click!</td></tr>');
      }
    });
  }

  // Sự kiện chọn ngày cho Affiliate Click
  $('#affiliateDailyDatePicker').on('change', function() {
    const val = $(this).val();
    if (val) {
      $('.btn-aff-quick-date').removeClass('active');
      loadAffiliateDailyStats(val);
    }
  });

  $(document).on('click', '.btn-aff-quick-date', function(e) {
    e.preventDefault();
    $('.btn-aff-quick-date').removeClass('active');
    $(this).addClass('active');
    const dt = $(this).data('date');
    loadAffiliateDailyStats(dt);
  });

  $(document).on('click', '.btn-aff-view-date', function(e) {
    e.preventDefault();
    const dt = $(this).data('date');
    if (dt) {
      $('.btn-aff-quick-date').removeClass('active');
      $('#affiliateDailyDatePicker').val(dt);
      loadAffiliateDailyStats(dt);
      $('html, body').animate({ scrollTop: $('#admTabAffiliate').offset().top - 40 }, 250);
    }
  });

  $('#btnRefreshAffiliateDaily').on('click', function(e) {
    e.preventDefault();
    loadAffiliateDailyStats(currentAffDailyDate);
  });

  // =========================================================================
  // JAVASCRIPT: THỐNG KÊ SỐ LƯỢNG ĐỌC THEO NGÀY (HÌNH 2: TOÀN TRANG, TỪNG TRUYỆN, TỪNG CHƯƠNG & LỊCH SỬ)
  // =========================================================================
  let currentReadingDate = 'today';
  let currentReadingStoryId = 0;
  let currentReadingSearch = '';
  let dailyReadingCachedData = null;

  function loadDailyReadingStats(date, storyId, search) {
    date = date || currentReadingDate || 'today';
    currentReadingDate = date;
    storyId = (storyId !== undefined) ? storyId : currentReadingStoryId;
    currentReadingStoryId = storyId;
    search = (search !== undefined) ? search : currentReadingSearch;
    currentReadingSearch = search;

    const $storiesBody = $('#dailyReadingStoriesBody');
    const $chapsBody   = $('#dailyReadingChaptersBody');
    const $histBody    = $('#dailyReadingHistoryBody');
    const $loadingRow  = '<tr><td colspan="9" style="text-align: center; padding: 25px; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin" style="margin-right: 6px; color: var(--primary-green);"></i>Đang tải dữ liệu lượt đọc...</td></tr>';

    $storiesBody.html($loadingRow);
    $chapsBody.html('<tr><td colspan="7" style="text-align: center; padding: 25px; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin" style="margin-right: 6px; color: var(--primary-green);"></i>Đang tải dữ liệu chương...</td></tr>');
    $histBody.html('<tr><td colspan="9" style="text-align: center; padding: 25px; color: var(--text-muted);"><i class="fa-solid fa-spinner fa-spin" style="margin-right: 6px; color: var(--primary-green);"></i>Đang tải lịch sử các ngày...</td></tr>');

    $.ajax({
      url: muopConfig.ajaxUrl,
      type: 'POST',
      data: {
        action: 'muop_get_daily_reading_stats',
        date: date,
        story_id: storyId,
        search: search,
        nonce: muopConfig.nonce
      },
      success: function(res) {
        if (!res || !res.success || !res.data) {
          const errRow = '<tr><td colspan="9" style="text-align: center; padding: 20px; color: #dc2626;"><i class="fa-solid fa-circle-exclamation"></i> Có lỗi khi tải dữ liệu! Vui lòng thử lại.</td></tr>';
          $storiesBody.html(errRow);
          return;
        }

        const d = res.data;
        dailyReadingCachedData = d;
        const sum = d.summary || {};
        const stories = d.stories || [];
        const chapters = d.chapters || [];
        const history = d.history || [];

        // 1. Cập nhật nhãn và 4 thẻ KPI toàn trang trong ngày
        $('#labelReadingDateCurrent').text(d.date_label || 'Hôm nay');
        if (d.selected_date && d.date_type === 'single') {
          $('#inputAnalyticsReadDate').val(d.selected_date);
        }

        $('#statDailySiteTotalReads').text(Number(sum.total_reads || 0).toLocaleString());
        $('#statDailySiteChapterReads').text(Number(sum.chapter_reads || 0).toLocaleString());
        $('#statDailySiteIntroViews').text(Number(sum.intro_views || 0).toLocaleString());
        $('#statDailySiteUniqueReaders').text(Number(sum.unique_readers || 0).toLocaleString());
        $('#badgeReadingTotalStories').text((sum.total_stories || 0) + ' truyện có lượt đọc');

        $('#countSubTabStories').text(stories.length);
        $('#countSubTabChapters').text(chapters.length);

        // 2. Render Bảng Từng Bộ Truyện
        if (!stories.length) {
          $storiesBody.empty();
          $('#dailyReadingStoriesEmpty').show();
        } else {
          $('#dailyReadingStoriesEmpty').hide();
          let sHtml = '';
          stories.forEach(function(st, idx) {
            const stt = idx + 1;
            const pct = st.percentage || 0;
            sHtml += '<tr>' +
              '<td style="text-align: center; font-weight: 700; color: var(--text-muted);">' + stt + '</td>' +
              '<td>' +
                '<div style="display: flex; align-items: center; gap: 10px;">' +
                  '<img src="' + escapeHtml(st.thumbnail) + '" alt="" style="width: 32px; height: 42px; object-fit: cover; border-radius: 3px; border: 1px solid var(--border-color); flex-shrink: 0;" />' +
                  '<div>' +
                    '<a href="' + escapeHtml(st.url) + '" target="_blank" style="font-weight: 700; color: var(--text-color); text-decoration: none; display: block; line-height: 1.3;">' + escapeHtml(st.story_title) + '</a>' +
                    '<span style="font-size: 11px; color: var(--text-muted);"><i class="fa-solid fa-list-check"></i> ' + (st.active_chapters || 0) + ' chương đọc trong ngày</span>' +
                  '</div>' +
                '</div>' +
              '</td>' +
              '<td><span style="font-size: 12.5px; color: var(--text-muted);"><i class="fa-solid fa-feather-pointed" style="color: var(--primary-green);"></i> ' + escapeHtml(st.author_name || 'Ban biên tập') + '</span></td>' +
              '<td style="text-align: center;"><span class="badge" style="background: #eff6ff; color: #1d4ed8; font-size: 13.5px; font-weight: 800; padding: 4px 10px; border-radius: 4px;">' + Number(st.total_reads || 0).toLocaleString() + '</span></td>' +
              '<td style="text-align: center;"><strong style="color: #15803d;">' + Number(st.chapter_reads || 0).toLocaleString() + '</strong></td>' +
              '<td style="text-align: center;"><strong style="color: #b45309;">' + Number(st.intro_views || 0).toLocaleString() + '</strong></td>' +
              '<td style="text-align: center;"><span style="color: #7e22ce; font-weight: 600;"><i class="fa-solid fa-users" style="font-size: 11px;"></i> ' + (st.unique_readers || 0) + '</span></td>' +
              '<td>' +
                '<div style="display: flex; align-items: center; gap: 8px;">' +
                  '<div style="flex: 1; height: 6px; background: #e2e8f0; border-radius: 3px; overflow: hidden;">' +
                    '<div style="width: ' + pct + '%; height: 100%; background: var(--primary-green); border-radius: 3px;"></div>' +
                  '</div>' +
                  '<span style="font-size: 11.5px; font-weight: 700; color: var(--text-muted); min-width: 38px; text-align: right;">' + pct + '%</span>' +
                '</div>' +
              '</td>' +
              '<td style="text-align: center;">' +
                '<button type="button" class="btn btn-outline btn-sm btn-view-story-chapters" data-story-id="' + st.story_id + '" data-story-title="' + escapeHtml(st.story_title) + '" style="font-size: 11.5px; padding: 3px 8px; border-radius: 4px;">' +
                  '<i class="fa-solid fa-list-ol"></i> Xem chương' +
                '</button>' +
              '</td>' +
            '</tr>';
          });
          $storiesBody.html(sHtml);
        }

        // 3. Render Bảng Từng Chương
        if (!chapters.length) {
          $chapsBody.empty();
          $('#dailyReadingChaptersEmpty').show();
        } else {
          $('#dailyReadingChaptersEmpty').hide();
          let cHtml = '';
          chapters.forEach(function(cp, idx) {
            const stt = idx + 1;
            cHtml += '<tr>' +
              '<td style="text-align: center; font-weight: 700; color: var(--text-muted);">' + stt + '</td>' +
              '<td><strong style="color: var(--text-color);">' + escapeHtml(cp.story_title) + '</strong></td>' +
              '<td>' +
                '<a href="' + escapeHtml(cp.url) + '" target="_blank" style="font-weight: 600; color: var(--primary-green); text-decoration: none;">' +
                  '<i class="fa-regular fa-file-lines" style="margin-right: 4px;"></i> ' + escapeHtml(cp.chapter_title) +
                '</a>' +
              '</td>' +
              '<td style="text-align: center;"><span class="badge" style="background: #f0fdf4; color: #15803d; font-size: 13px; font-weight: 800; padding: 3px 9px; border-radius: 4px;">' + Number(cp.total_reads || 0).toLocaleString() + '</span></td>' +
              '<td style="text-align: center;"><span style="color: #7e22ce; font-weight: 600;"><i class="fa-solid fa-users" style="font-size: 11px;"></i> ' + (cp.unique_readers || 0) + '</span></td>' +
              '<td style="text-align: center; font-weight: 600; color: var(--text-muted);">' + (cp.percentage || 0) + '%</td>' +
              '<td style="text-align: center; font-size: 12px; color: var(--text-muted);">' + escapeHtml(cp.last_read_time || '--') + '</td>' +
            '</tr>';
          });
          $chapsBody.html(cHtml);
        }

        // 4. Render Bảng Lịch Sử Các Ngày Trước Đó
        if (!history.length) {
          $histBody.html('<tr><td colspan="9" style="text-align: center; padding: 25px; color: var(--text-muted);">Chưa có dữ liệu lịch sử các ngày.</td></tr>');
        } else {
          let hHtml = '';
          history.forEach(function(hi) {
            const isSelected = (hi.date === d.selected_date && d.date_type === 'single');
            const rowBg = isSelected ? 'style="background: #f0fdf4; font-weight: 600;"' : '';
            const tagBadge = hi.day_tag === 'Hôm nay' 
              ? '<span class="badge" style="background: #dcfce7; color: #15803d; font-size: 11px;">Hôm nay</span>'
              : (hi.day_tag === 'Hôm qua' 
                  ? '<span class="badge" style="background: #e0f2fe; color: #0369a1; font-size: 11px;">Hôm qua</span>'
                  : (hi.day_tag === 'Hôm kia' 
                      ? '<span class="badge" style="background: #f3e8ff; color: #7e22ce; font-size: 11px;">Hôm kia</span>'
                      : '<span style="color: var(--text-muted); font-size: 12px;">' + escapeHtml(hi.day_tag) + '</span>'));

            hHtml += '<tr ' + rowBg + '>' +
              '<td><strong style="color: var(--text-color);">' + escapeHtml(hi.date_formatted) + '</strong></td>' +
              '<td>' + tagBadge + '</td>' +
              '<td style="text-align: center;"><span class="badge" style="background: #eff6ff; color: #1d4ed8; font-size: 13.5px; font-weight: 800; padding: 4px 10px;">' + Number(hi.total_reads || 0).toLocaleString() + '</span></td>' +
              '<td style="text-align: center;"><strong style="color: #15803d;">' + Number(hi.chapter_reads || 0).toLocaleString() + '</strong></td>' +
              '<td style="text-align: center;"><strong style="color: #b45309;">' + Number(hi.intro_views || 0).toLocaleString() + '</strong></td>' +
              '<td style="text-align: center;"><span style="color: #7e22ce; font-weight: 600;"><i class="fa-solid fa-users"></i> ' + (hi.unique_readers || 0) + '</span></td>' +
              '<td style="text-align: center;"><span class="badge" style="background: #f1f5f9; color: var(--text-color); font-size: 12px;">' + (hi.total_stories || 0) + ' truyện</span></td>' +
              '<td style="text-align: center; font-size: 12px; color: var(--text-muted);">' + escapeHtml(hi.last_time || '--') + '</td>' +
              '<td style="text-align: center;">' +
                '<button type="button" class="btn btn-outline btn-sm btn-reading-view-date" data-date="' + escapeHtml(hi.date) + '" style="font-size: 11.5px; padding: 3px 8px; border-radius: 4px;">' +
                  '<i class="fa-solid fa-eye"></i> Xem ngày này' +
                '</button>' +
              '</td>' +
            '</tr>';
          });
          $histBody.html(hHtml);
        }
      },
      error: function() {
        $storiesBody.html('<tr><td colspan="9" style="text-align: center; padding: 20px; color: #dc2626;"><i class="fa-solid fa-circle-exclamation"></i> Lỗi kết nối khi lấy dữ liệu lượt đọc!</td></tr>');
      }
    });
  }

  // Sự kiện chọn ngày cho Reading Stats
  $('#inputAnalyticsReadDate').on('change', function() {
    const val = $(this).val();
    if (val) {
      $('.btn-read-quick-date').removeClass('active');
      loadDailyReadingStats(val, currentReadingStoryId, currentReadingSearch);
    }
  });

  $(document).on('click', '.btn-read-quick-date', function(e) {
    e.preventDefault();
    $('.btn-read-quick-date').removeClass('active');
    $(this).addClass('active');
    const dt = $(this).data('date');
    loadDailyReadingStats(dt, currentReadingStoryId, currentReadingSearch);
  });

  $(document).on('click', '.btn-reading-view-date', function(e) {
    e.preventDefault();
    const dt = $(this).data('date');
    if (dt) {
      $('.btn-read-quick-date').removeClass('active');
      $('#inputAnalyticsReadDate').val(dt);
      loadDailyReadingStats(dt, currentReadingStoryId, currentReadingSearch);
      // Switch back to "by-story" panel
      $('.btn-subtab-reading').css({ background: '#ffffff', color: 'var(--text-color)', borderColor: 'var(--border-color)' });
      $('[data-subtab="by-story"]').css({ background: '#f0fdf4', color: '#166534', borderColor: '#86efac' }).addClass('active');
      $('.reading-subtab-panel').hide();
      $('#panelReadingByStory').show();
      $('html, body').animate({ scrollTop: $('#admTabAnalytics').offset().top - 40 }, 250);
    }
  });

  // Chuyển tab con: Từng Truyện / Từng Chương / Lịch Sử
  $(document).on('click', '.btn-subtab-reading', function(e) {
    e.preventDefault();
    $('.btn-subtab-reading').removeClass('active').css({ background: '#ffffff', color: 'var(--text-color)', borderColor: 'var(--border-color)' });
    $(this).addClass('active').css({ background: '#f0fdf4', color: '#166534', borderColor: '#86efac' });
    const tab = $(this).data('subtab');
    $('.reading-subtab-panel').hide();
    if (tab === 'by-story') {
      $('#panelReadingByStory').show();
    } else if (tab === 'by-chapter') {
      $('#panelReadingByChapter').show();
    } else if (tab === 'by-history') {
      $('#panelReadingByHistory').show();
    }
  });

  // =========================================================================
  // CUSTOM STORY SELECTOR LOGIC (ĐẸP, CÓ TÌM KIẾM, ĐỒNG BỘ 2 CHIỀU)
  // =========================================================================
  const $storySelectContainer = $('#customReadingStorySelect');
  const $storySelectTrigger   = $('#btnStorySelectTrigger');
  const $storySelectTriggerText = $('#storySelectTriggerText');
  const $storySelectClear     = $('#btnStorySelectClear');
  const $storyTriggerIcon     = $('#storyTriggerIcon');
  const $storySelectDropdown  = $('#storySelectDropdown');
  const $storySearchInput     = $('#inputFilterStoryOptions');
  const $storySearchClear     = $('#btnClearStorySearch');
  const $storyList            = $('#storyDropdownList');
  const $storyItems           = $storyList.find('.story-dropdown-item');
  const $storyEmpty           = $('#storyDropdownEmpty');
  const $nativeStorySelect    = $('#selectReadingStoryFilter');

  function openStoryDropdown() {
    $storySelectContainer.addClass('open');
    $storySearchInput.val('').trigger('input');
    setTimeout(function() { $storySearchInput.focus(); }, 60);
  }

  function closeStoryDropdown() {
    $storySelectContainer.removeClass('open');
  }

  $storySelectTrigger.on('click', function(e) {
    e.stopPropagation();
    if ($storySelectContainer.hasClass('open')) {
      closeStoryDropdown();
    } else {
      openStoryDropdown();
    }
  });

  $(document).on('click', function(e) {
    if (!$(e.target).closest('#customReadingStorySelect').length) {
      closeStoryDropdown();
    }
  });

  $storySelectDropdown.on('click', function(e) {
    e.stopPropagation();
  });

  // Filter items as user types
  $storySearchInput.on('input', function() {
    const q = $(this).val().trim().toLowerCase();
    let visibleCount = 0;

    if (q.length > 0) {
      $storySearchClear.show();
    } else {
      $storySearchClear.hide();
    }

    $storyItems.each(function() {
      const $item = $(this);
      const text = ($item.data('search-text') || '').toString().toLowerCase();
      if (!q || text.indexOf(q) !== -1) {
        $item.show();
        visibleCount++;
      } else {
        $item.hide();
      }
    });

    if (visibleCount === 0) {
      $storyEmpty.show();
    } else {
      $storyEmpty.hide();
    }
  });

  $storySearchClear.on('click', function() {
    $storySearchInput.val('').trigger('input').focus();
  });

  // Keyboard navigation inside dropdown search
  $storySearchInput.on('keydown', function(e) {
    if (e.key === 'Escape') {
      closeStoryDropdown();
    } else if (e.key === 'Enter') {
      e.preventDefault();
      const $firstVisible = $storyItems.filter(':visible').first();
      if ($firstVisible.length) {
        $firstVisible.trigger('click');
      }
    }
  });

  // Handle item click
  $storyItems.on('click', function() {
    const sId = parseInt($(this).data('story-id'), 10) || 0;
    updateCustomStorySelectorUI(sId);
    closeStoryDropdown();
    $nativeStorySelect.val(sId).trigger('change');
  });

  // Clear button on trigger
  $storySelectClear.on('click', function(e) {
    e.stopPropagation();
    updateCustomStorySelectorUI(0);
    closeStoryDropdown();
    $nativeStorySelect.val(0).trigger('change');
  });

  // Global UI sync function
  window.updateCustomStorySelectorUI = function(storyId) {
    storyId = parseInt(storyId, 10) || 0;
    $storyItems.removeClass('active');
    const $targetItem = $storyItems.filter('[data-story-id="' + storyId + '"]');
    
    if ($targetItem.length) {
      $targetItem.addClass('active');
    } else {
      $storyItems.filter('[data-story-id="0"]').addClass('active');
    }

    if (storyId === 0) {
      $storySelectTriggerText.text('Tất cả truyện (' + ($storyItems.length - 1) + ')');
      $storyTriggerIcon.html('<i class="fa-solid fa-book-bookmark"></i>');
      $storySelectClear.hide();
      $storySelectTrigger.attr('title', 'Đang xem tất cả truyện');
    } else {
      const title = $targetItem.data('story-title') || 'Truyện #' + storyId;
      const thumb = $targetItem.data('story-thumb');
      $storySelectTriggerText.text(title);
      $storySelectTrigger.attr('title', 'Đang lọc: ' + title);
      if (thumb) {
        $storyTriggerIcon.html('<img src="' + thumb + '" alt="" />');
      } else {
        $storyTriggerIcon.html('<i class="fa-solid fa-book-open"></i>');
      }
      $storySelectClear.show();
    }
  };

  // Xem chi tiết chương của một truyện
  $(document).on('click', '.btn-view-story-chapters', function(e) {
    e.preventDefault();
    const sId = $(this).data('story-id');
    if (sId) {
      $('#selectReadingStoryFilter').val(sId);
      if (window.updateCustomStorySelectorUI) { window.updateCustomStorySelectorUI(sId); }
      currentReadingStoryId = sId;
      // Switch to chapter tab
      $('.btn-subtab-reading').removeClass('active').css({ background: '#ffffff', color: 'var(--text-color)', borderColor: 'var(--border-color)' });
      $('[data-subtab="by-chapter"]').addClass('active').css({ background: '#f0fdf4', color: '#166534', borderColor: '#86efac' });
      $('.reading-subtab-panel').hide();
      $('#panelReadingByChapter').show();
      loadDailyReadingStats(currentReadingDate, sId, currentReadingSearch);
    }
  });

  // Bộ lọc select truyện
  $('#selectReadingStoryFilter').on('change', function() {
    const sId = parseInt($(this).val(), 10) || 0;
    currentReadingStoryId = sId;
    loadDailyReadingStats(currentReadingDate, sId, currentReadingSearch);
  });

  // Tìm kiếm realtime (debounce 300ms)
  let readingSearchTimeout = null;
  $('#inputDailyReadingSearch').on('input', function() {
    clearTimeout(readingSearchTimeout);
    const q = $(this).val();
    readingSearchTimeout = setTimeout(function() {
      currentReadingSearch = q;
      loadDailyReadingStats(currentReadingDate, currentReadingStoryId, q);
    }, 300);
  });

  $('#btnRefreshDailyReading').on('click', function(e) {
    e.preventDefault();
    loadDailyReadingStats(currentReadingDate, currentReadingStoryId, currentReadingSearch);
  });

  // Khởi chạy khi tải trang
  setTimeout(function() {
    loadDailyReadingStats('today');
    loadAffiliateDailyStats('today');
  }, 300);

    const originalSwitchAdminTab = switchAdminTab;
  switchAdminTab = function(tabId) {
    originalSwitchAdminTab(tabId);
    setTimeout(function() {
      initTableScrollControls();
      $('.db-table-container, .table-responsive').trigger('check-table-scroll');
    }, 80);
    setTimeout(function() {
      $('.db-table-container, .table-responsive').trigger('check-table-scroll');
    }, 280);
  };
});
</script>

<?php
get_template_part('templates/modal-edit-story-master');
get_template_part('templates/modal-admin-popups');
get_template_part('templates/modal-schedule-story');
get_footer();
