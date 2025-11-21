<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POPSPACE - Dashboard Administrateur</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #217EFD 0%, #1a66d9 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 4px 0 15px rgba(33, 126, 253, 0.2);
        }

        .sidebar-header {
            padding: 30px 25px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .sidebar-header h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .sidebar-header p {
            opacity: 0.8;
            font-size: 0.9rem;
        }

        .nav-menu {
            padding: 20px 0;
        }

        .nav-item {
            margin-bottom: 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: white;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            cursor: pointer;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }

        .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            border-right: 4px solid white;
        }

        .nav-link .icon {
            font-size: 1.3rem;
            margin-right: 15px;
            width: 25px;
            text-align: center;
        }

        .stats-overview {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 20px;
            margin-bottom: 30px;
            padding: 0 20px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(33, 126, 253, 0.15);
            border-color: #217EFD;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: #217EFD;
            margin-bottom: 8px;
        }

        .stat-label {
            color: #666;
            font-size: 0.9rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }

        .page-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 30px;
            padding: 25px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        }

        .page-title {
            font-size: 2rem;
            color: #217EFD;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .content-section {
            display: none;
            animation: fadeIn 0.4s ease-out;
        }

        .content-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .data-table {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 30px;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            border-bottom: 2px solid #F1F5F7;
        }

        .table-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #217EFD;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #217EFD, #1a66d9);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(33, 126, 253, 0.3);
        }

        .btn-success {
            background: linear-gradient(135deg, #27ae60, #2ecc71);
            color: white;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            color: white;
        }

        .table-content {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 18px 20px;
            text-align: left;
            border-bottom: 1px solid #F1F5F7;
        }

        th {
            background: #f8fafc;
            font-weight: 600;
            color: #333;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            font-size: 0.95rem;
            color: #555;
        }

        tr:hover {
            background: rgba(33, 126, 253, 0.05);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-active {
            background: rgba(39, 174, 96, 0.1);
            color: #27ae60;
            border: 1px solid rgba(39, 174, 96, 0.3);
        }

        .status-pending {
            background: rgba(243, 156, 18, 0.1);
            color: #f39c12;
            border: 1px solid rgba(243, 156, 18, 0.3);
        }

        .status-inactive {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
            border: 1px solid rgba(231, 76, 60, 0.3);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 2000;
            backdrop-filter: blur(5px);
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 25px;
            padding: 40px;
            max-width: 600px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from { 
                opacity: 0; 
                transform: translateY(-50px) scale(0.9); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #F1F5F7;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #217EFD;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 1.8rem;
            color: #999;
            cursor: pointer;
            padding: 5px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .close-btn:hover {
            background: #f1f5f7;
            color: #666;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 15px 18px;
            border: 2px solid #F1F5F7;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #217EFD;
            outline: none;
            box-shadow: 0 0 0 4px rgba(33, 126, 253, 0.1);
            transform: translateY(-2px);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .campaign-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            border: 2px solid transparent;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .campaign-card:hover {
            border-color: #217EFD;
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(33, 126, 253, 0.15);
        }

        .campaign-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .campaign-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: #217EFD;
        }

        .campaign-status {
            font-size: 0.9rem;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
        }

        .status-scheduled {
            background: rgba(52, 152, 219, 0.1);
            color: #3498db;
            border: 1px solid rgba(52, 152, 219, 0.3);
        }

        .status-running {
            background: rgba(39, 174, 96, 0.1);
            color: #27ae60;
            border: 1px solid rgba(39, 174, 96, 0.3);
        }

        .status-completed {
            background: rgba(149, 165, 166, 0.1);
            color: #95a5a6;
            border: 1px solid rgba(149, 165, 166, 0.3);
        }

        .campaign-progress {
            margin: 15px 0;
        }

        .progress-bar {
            height: 8px;
            background: #F1F5F7;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #217EFD, #1a66d9);
            border-radius: 4px;
            transition: width 0.3s ease;
        }

        .progress-text {
            font-size: 0.85rem;
            color: #666;
        }

        .campaign-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .code-display {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            border: 2px dashed #217EFD;
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            font-family: 'Courier New', monospace;
            font-size: 1.2rem;
            font-weight: 700;
            color: #217EFD;
            letter-spacing: 2px;
            margin-top: 10px;
        }

        .search-filter {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            padding: 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .search-input {
            flex: 1;
            padding: 12px 18px;
            border: 2px solid #F1F5F7;
            border-radius: 10px;
            font-size: 14px;
        }

        .filter-select {
            padding: 12px 15px;
            border: 2px solid #F1F5F7;
            border-radius: 10px;
            font-size: 14px;
            min-width: 150px;
        }

        .tabs {
            display: flex;
            background: white;
            border-radius: 15px;
            padding: 5px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .tab {
            flex: 1;
            padding: 15px 20px;
            text-align: center;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            color: #666;
        }

        .tab.active {
            background: linear-gradient(135deg, #217EFD, #1a66d9);
            color: white;
            box-shadow: 0 4px 15px rgba(33, 126, 253, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 60px 30px;
            color: #666;
        }

        .empty-state .icon {
            font-size: 4rem;
            opacity: 0.3;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            color: #333;
        }

        @media (max-width: 1200px) {
            .stats-overview {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .stats-overview {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .campaign-actions {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar Navigation -->
        <nav class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <h1>POPSPACE</h1>
                <p>Dashboard Admin</p>
            </div>
            
            <div class="nav-menu">
                <div class="nav-item">
                    <a href="#" class="nav-link active" onclick="showSection('accueil')">
                        <span class="icon">🏠</span>
                        <span>ACCUEIL</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('admin')">
                        <span class="icon">👥</span>
                        <span>ADMIN</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('popp')">
                        <span class="icon">🎯</span>
                        <span>POPP</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('posteurs')">
                        <span class="icon">📱</span>
                        <span>POSTEURS</span>
                    </a>
                </div>
                <div class="nav-item">
                    <a href="#" class="nav-link" onclick="showSection('campagnes')">
                        <span class="icon">🚀</span>
                        <span>CAMPAGNES</span>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Section Accueil -->
            <div id="accueil" class="content-section active">
                <div class="page-header">
                    <h1 class="page-title">🏠 Dashboard POPSPACE</h1>
                </div>

                <div class="stats-overview">
                    <div class="stat-card">
                        <div class="stat-number">225,456</div>
                        <div class="stat-label">Utilisateurs Total</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">56,254</div>
                        <div class="stat-label">Posteurs Actifs</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">76,000</div>
                        <div class="stat-label">Publications</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">106,584</div>
                        <div class="stat-label">Revenus (FCFA)</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number">16,004</div>
                        <div class="stat-label">Campagnes</div>
                    </div>
                </div>

                <div class="data-table" style="margin-bottom: 30px;">
                    <div class="table-header">
                        <h3 class="table-title">📊 Vues totales par réseau social (Aujourd'hui)</h3>
                        <div style="display: flex; gap: 10px; align-items: center;">
                            <input type="date" id="dateFilter" class="filter-select" style="padding: 8px 12px;">
                            <button class="btn btn-primary" style="padding: 8px 15px; font-size: 13px;" onclick="refreshVuesStats()">🔄 Actualiser</button>
                        </div>
                    </div>
                    <div style="padding: 30px;">
                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
                            <div style="background: linear-gradient(135deg, #FFFC00, #f1c40f); padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(241, 196, 15, 0.3); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                                    <span style="font-size: 2.5rem;">📱</span>
                                    <span style="font-weight: 700; font-size: 0.9rem; background: rgba(0,0,0,0.1); padding: 5px 10px; border-radius: 20px;">Snapchat</span>
                                </div>
                                <div style="font-size: 2.5rem; font-weight: 700; color: #000; margin-bottom: 5px;" id="snapchatVues">124,567</div>
                                <div style="font-size: 0.85rem; color: rgba(0,0,0,0.7);">Vues totales</div>
                                <div style="margin-top: 10px; font-size: 0.8rem; color: rgba(0,0,0,0.6);">
                                    <span style="color: #27ae60; font-weight: 600;">↗ +12.5%</span> vs hier
                                </div>
                            </div>

                            <div style="background: linear-gradient(135deg, #25D366, #20b358); padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                                    <span style="font-size: 2.5rem;">💬</span>
                                    <span style="font-weight: 700; font-size: 0.9rem; background: rgba(255,255,255,0.2); padding: 5px 10px; border-radius: 20px; color: white;">WhatsApp</span>
                                </div>
                                <div style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 5px;" id="whatsappVues">89,234</div>
                                <div style="font-size: 0.85rem; color: rgba(255,255,255,0.9);">Vues totales</div>
                                <div style="margin-top: 10px; font-size: 0.8rem; color: rgba(255,255,255,0.8);">
                                    <span style="color: #fff; font-weight: 600;">↗ +8.3%</span> vs hier
                                </div>
                            </div>

                            <div style="background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(220, 39, 67, 0.3); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                                    <span style="font-size: 2.5rem;">📸</span>
                                    <span style="font-weight: 700; font-size: 0.9rem; background: rgba(255,255,255,0.2); padding: 5px 10px; border-radius: 20px; color: white;">Instagram</span>
                                </div>
                                <div style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 5px;" id="instagramVues">156,892</div>
                                <div style="font-size: 0.85rem; color: rgba(255,255,255,0.9);">Vues totales</div>
                                <div style="margin-top: 10px; font-size: 0.8rem; color: rgba(255,255,255,0.8);">
                                    <span style="color: #fff; font-weight: 600;">↗ +15.7%</span> vs hier
                                </div>
                            </div>

                            <div style="background: linear-gradient(135deg, #1877F2, #166fe5); padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(24, 119, 242, 0.3); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                                    <span style="font-size: 2.5rem;">👥</span>
                                    <span style="font-weight: 700; font-size: 0.9rem; background: rgba(255,255,255,0.2); padding: 5px 10px; border-radius: 20px; color: white;">Facebook</span>
                                </div>
                                <div style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 5px;" id="facebookVues">98,456</div>
                                <div style="font-size: 0.85rem; color: rgba(255,255,255,0.9);">Vues totales</div>
                                <div style="margin-top: 10px; font-size: 0.8rem; color: rgba(255,255,255,0.8);">
                                    <span style="color: #fff; font-weight: 600;">↗ +6.2%</span> vs hier
                                </div>
                            </div>

                            <div style="background: linear-gradient(135deg, #FF0000, #cc0000); padding: 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(255, 0, 0, 0.3); transition: transform 0.3s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px;">
                                    <span style="font-size: 2.5rem;">▶️</span>
                                    <span style="font-weight: 700; font-size: 0.9rem; background: rgba(255,255,255,0.2); padding: 5px 10px; border-radius: 20px; color: white;">YouTube</span>
                                </div>
                                <div style="font-size: 2.5rem; font-weight: 700; color: white; margin-bottom: 5px;" id="youtubeVues">67,123</div>
                                <div style="font-size: 0.85rem; color: rgba(255,255,255,0.9);">Vues totales</div>
                                <div style="margin-top: 10px; font-size: 0.8rem; color: rgba(255,255,255,0.8);">
                                    <span style="color: #fff; font-weight: 600;">↗ +10.4%</span> vs hier
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 30px; padding: 20px; background: #f8fafc; border-radius: 12px; border-left: 4px solid #217EFD;">
                            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
                                <div>
                                    <div style="font-size: 0.85rem; color: #666; margin-bottom: 5px;">📊 TOTAL TOUTES PLATEFORMES</div>
                                    <div style="font-size: 2rem; font-weight: 700; color: #217EFD;" id="totalVues">536,272</div>
                                </div>
                                <div style="text-align: right;">
                                    <div style="font-size: 0.85rem; color: #666; margin-bottom: 5px;">📈 Évolution globale</div>
                                    <div style="font-size: 1.3rem; font-weight: 600; color: #27ae60;">+11.2% vs hier</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="data-table">
                    <div class="table-header">
                        <h3 class="table-title">📊 Activité Récente</h3>
                    </div>
                    <div class="table-content">
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Action</th>
                                    <th>Utilisateur</th>
                                    <th>Détails</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>11/08/2025 14:30</td>
                                    <td>Nouvelle inscription</td>
                                    <td>Aminata Ouédraogo</td>
                                    <td>Posteur - Secteur 15</td>
                                    <td><span class="status-badge status-pending">En Attente</span></td>
                                </tr>
                                <tr>
                                    <td>11/08/2025 13:15</td>
                                    <td>Campagne lancée</td>
                                    <td>Admin System</td>
                                    <td>Campagne Mode Été 2025</td>
                                    <td><span class="status-badge status-active">Active</span></td>
                                </tr>
                                <tr>
                                    <td>11/08/2025 11:45</td>
                                    <td>Paiement effectué</td>
                                    <td>Ibrahim Sawadogo</td>
                                    <td>+15,000 FCFA</td>
                                    <td><span class="status-badge status-active">Complété</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section Admin -->
            <div id="admin" class="content-section">
                <div class="page-header">
                    <h1 class="page-title">👥 Gestion des Administrateurs</h1>
                    <button class="btn btn-primary" onclick="openModal('createAdminModal')">
                        ➕ Créer un administrateur
                    </button>
                </div>

                <div class="data-table">
                    <div class="table-header">
                        <h3 class="table-title">Liste des administrateurs</h3>
                    </div>
                    <div class="search-filter">
                        <input type="text" class="search-input" placeholder="🔍 Rechercher un administrateur...">
                        <select class="filter-select">
                            <option>Tous les statuts</option>
                            <option>Actif</option>
                            <option>Inactif</option>
                        </select>
                    </div>
                    <div class="table-content">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom & Prénom</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Date de création</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#ADM001</td>
                                    <td>Konaté Moussa</td>
                                    <td>moussa@popspace.bf</td>
                                    <td>Super Admin</td>
                                    <td>15/01/2025</td>
                                    <td><span class="status-badge status-active">Actif</span></td>
                                    <td>
                                        <button class="btn btn-warning" style="padding: 8px 12px; font-size: 12px;">✏️ Modifier</button>
                                        <button class="btn btn-danger" style="padding: 8px 12px; font-size: 12px;">🗑️ Supprimer</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#ADM002</td>
                                    <td>Traoré Fatou</td>
                                    <td>fatou@popspace.bf</td>
                                    <td>Admin Contenu</td>
                                    <td>20/02/2025</td>
                                    <td><span class="status-badge status-active">Actif</span></td>
                                    <td>
                                        <button class="btn btn-warning" style="padding: 8px 12px; font-size: 12px;">✏️ Modifier</button>
                                        <button class="btn btn-danger" style="padding: 8px 12px; font-size: 12px;">🗑️ Supprimer</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section POPP (Parrains) -->
            <div id="popp" class="content-section">
                <div class="page-header">
                    <h1 class="page-title">🎯 Gestion des Parrains</h1>
                    <button class="btn btn-primary" onclick="openModal('createParrainModal')">
                        ➕ Créer un nouveau profil parrain
                    </button>
                </div>

                <div class="data-table">
                    <div class="table-header">
                        <h3 class="table-title">Liste des parrains</h3>
                        <div style="font-size: 0.9rem; color: #666; font-style: italic;">
                            NB : Les parrains peuvent suivre les revenus que génèrent leurs posteurs
                        </div>
                    </div>
                    <div class="search-filter">
                        <input type="text" class="search-input" placeholder="🔍 Rechercher un parrain...">
                        <select class="filter-select">
                            <option>Tous les parrains</option>
                            <option>Actifs</option>
                            <option>Inactifs</option>
                        </select>
                    </div>
                    <div class="table-content">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nom & Prénom</th>
                                    <th>Email</th>
                                    <th>Numéro</th>
                                    <th>Code POPP Généré</th>
                                    <th>Nb Posteurs</th>
                                    <th>Revenus Totaux</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#PAR001</td>
                                    <td>Ouédraogo Paul</td>
                                    <td>paul.ouedraogo@gmail.com</td>
                                    <td>+226 70 12 34 56</td>
                                    <td>
                                        <div class="code-display">POPP2025-PAU789</div>
                                    </td>
                                    <td>12</td>
                                    <td>450,000 FCFA</td>
                                    <td>
                                        <button class="btn btn-success" style="padding: 8px 12px; font-size: 12px;">📊 Voir revenus</button>
                                        <button class="btn btn-warning" style="padding: 8px 12px; font-size: 12px;">✏️ Modifier</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#PAR002</td>
                                    <td>Sawadogo Marie</td>
                                    <td>marie.sawadogo@yahoo.fr</td>
                                    <td>+226 75 98 76 54</td>
                                    <td>
                                        <div class="code-display">POPP2025-MAR456</div>
                                    </td>
                                    <td>8</td>
                                    <td>280,000 FCFA</td>
                                    <td>
                                        <button class="btn btn-success" style="padding: 8px 12px; font-size: 12px;">📊 Voir revenus</button>
                                        <button class="btn btn-warning" style="padding: 8px 12px; font-size: 12px;">✏️ Modifier</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section Posteurs -->
            <div id="posteurs" class="content-section">
                <div class="page-header">
                    <h1 class="page-title">📱 Gestion des Posteurs</h1>
                </div>

                <div style="margin-bottom: 20px; padding: 15px; background: rgba(33, 126, 253, 0.1); border-radius: 12px; color: #217EFD; font-size: 0.9rem;">
                    <strong>📌 Note :</strong> L'admin doit pouvoir voir la date d'inscription des posteurs et changer le statut : ACTIF, EN ATTENTE, DÉSACTIVÉ
                </div>

                <div class="tabs">
                    <div class="tab active" onclick="switchPosteurTab('tous')">Liste des posteurs</div>
                    <div class="tab" onclick="switchPosteurTab('attente')">Posteurs en attente</div>
                    <div class="tab" onclick="switchPosteurTab('desactives')">Posteurs désactivés</div>
                </div>

                <div class="data-table">
                    <div class="table-header">
                        <h3 class="table-title" id="posteurTableTitle">📋 Tous les posteurs</h3>
                    </div>
                    <div class="search-filter">
                        <input type="text" class="search-input" placeholder="🔍 Rechercher un posteur...">
                        <select class="filter-select">
                            <option>Tous les statuts</option>
                            <option>Actif</option>
                            <option>En Attente</option>
                            <option>Désactivé</option>
                        </select>
                        <select class="filter-select">
                            <option>Toutes les villes</option>
                            <option>Ouagadougou</option>
                            <option>Bobo-Dioulasso</option>
                            <option>Koudougou</option>
                        </select>
                    </div>
                    <div class="table-content">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Posteur</th>
                                    <th>Contact</th>
                                    <th>Localisation</th>
                                    <th>Date inscription</th>
                                    <th>Parrain</th>
                                    <th>Réseaux sociaux</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="posteurTableBody">
                                <tr>
                                    <td>#POS001</td>
                                    <td>
                                        <div style="display: flex; flex-direction: column;">
                                            <strong>Aminata Ouédraogo</strong>
                                            <small style="color: #666;">@aminata_bf</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.85rem;">
                                            📧 aminata@exemple.com<br>
                                            📱 +226 70 11 22 33
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.85rem;">
                                            🇧🇫 Burkina Faso<br>
                                            📍 Ouagadougou, Wemtenga
                                        </div>
                                    </td>
                                    <td>11/08/2025 14:30</td>
                                    <td>Paul Ouédraogo</td>
                                    <td>
                                        <div style="display: flex; gap: 5px; font-size: 1.1rem;">
                                            📱 💬 📸 👥
                                        </div>
                                    </td>
                                    <td><span class="status-badge status-pending">En Attente</span></td>
                                    <td>
                                        <select class="btn btn-primary" style="padding: 8px 12px; font-size: 12px;" onchange="changePosteurStatus(this, 'POS001')">
                                            <option value="pending" selected>En Attente</option>
                                            <option value="active">Actif</option>
                                            <option value="inactive">Désactivé</option>
                                        </select>
                                        <button class="btn btn-success" style="padding: 8px 12px; font-size: 12px; margin-left: 5px;" onclick="viewPosteurDetails('POS001')">👁️ Voir</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#POS002</td>
                                    <td>
                                        <div style="display: flex; flex-direction: column;">
                                            <strong>Ibrahim Sawadogo</strong>
                                            <small style="color: #666;">@ibrahim_show</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.85rem;">
                                            📧 ibrahim@gmail.com<br>
                                            📱 +226 75 44 55 66
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.85rem;">
                                            🇧🇫 Burkina Faso<br>
                                            📍 Ouagadougou, Cissin
                                        </div>
                                    </td>
                                    <td>08/08/2025 09:15</td>
                                    <td>Marie Sawadogo</td>
                                    <td>
                                        <div style="display: flex; gap: 5px; font-size: 1.1rem;">
                                            📱 💬 📸
                                        </div>
                                    </td>
                                    <td><span class="status-badge status-active">Actif</span></td>
                                    <td>
                                        <select class="btn btn-primary" style="padding: 8px 12px; font-size: 12px;" onchange="changePosteurStatus(this, 'POS002')">
                                            <option value="pending">En Attente</option>
                                            <option value="active" selected>Actif</option>
                                            <option value="inactive">Désactivé</option>
                                        </select>
                                        <button class="btn btn-success" style="padding: 8px 12px; font-size: 12px; margin-left: 5px;" onclick="viewPosteurDetails('POS002')">👁️ Voir</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>#POS003</td>
                                    <td>
                                        <div style="display: flex; flex-direction: column;">
                                            <strong>Fatou Traoré</strong>
                                            <small style="color: #666;">@fatou_style</small>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.85rem;">
                                            📧 fatou@yahoo.fr<br>
                                            📱 +226 78 99 88 77
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 0.85rem;">
                                            🇧🇫 Burkina Faso<br>
                                            📍 Bobo-Dioulasso
                                        </div>
                                    </td>
                                    <td>05/08/2025 16:45</td>
                                    <td>Paul Ouédraogo</td>
                                    <td>
                                        <div style="display: flex; gap: 5px; font-size: 1.1rem;">
                                            📱 📸 👥
                                        </div>
                                    </td>
                                    <td><span class="status-badge status-inactive">Désactivé</span></td>
                                    <td>
                                        <select class="btn btn-primary" style="padding: 8px 12px; font-size: 12px;" onchange="changePosteurStatus(this, 'POS003')">
                                            <option value="pending">En Attente</option>
                                            <option value="active">Actif</option>
                                            <option value="inactive" selected>Désactivé</option>
                                        </select>
                                        <button class="btn btn-success" style="padding: 8px 12px; font-size: 12px; margin-left: 5px;" onclick="viewPosteurDetails('POS003')">👁️ Voir</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Section Campagnes -->
            <div id="campagnes" class="content-section">
                <div class="page-header">
                    <h1 class="page-title">🚀 Gestion des Campagnes</h1>
                    <button class="btn btn-primary" onclick="openModal('createCampaignModal')">
                        ➕ Créer une campagne
                    </button>
                </div>

                <div class="tabs">
                    <div class="tab active" onclick="switchCampaignTab('all')">Liste des campagnes</div>
                    <div class="tab" onclick="switchCampaignTab('running')">Campagnes en cours</div>
                    <div class="tab" onclick="switchCampaignTab('completed')">Campagnes terminées</div>
                    <div class="tab" onclick="switchCampaignTab('deleted')">Campagnes supprimées</div>
                </div>

                <div id="campaignContent">
                    <div class="campaign-card">
                        <div class="campaign-header">
                            <div class="campaign-name">🌞 Campagne Mode Été 2025</div>
                            <div class="campaign-status status-scheduled">📅 Programmée</div>
                        </div>
                        <div class="campaign-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 0%"></div>
                            </div>
                            <div class="progress-text">Jour 0 / 30 • Débute le 15/08/2025</div>
                        </div>
                        <div style="margin: 15px 0; font-size: 0.9rem; color: #666;">
                            <strong>Objectif:</strong> Promouvoir les nouvelles collections de mode estivale<br>
                            <strong>Budget:</strong> 2,500,000 FCFA<br>
                            <strong>Posteurs sélectionnés:</strong> 45
                        </div>
                        <div class="campaign-actions">
                            <button class="btn btn-success">🚀 Lancer</button>
                            <button class="btn btn-warning">✏️ Modifier</button>
                            <button class="btn btn-secondary">⏸️ Programmer</button>
                            <button class="btn btn-danger">❌ Désactiver</button>
                        </div>
                    </div>

                    <div class="campaign-card">
                        <div class="campaign-header">
                            <div class="campaign-name">🍕 Campagne Restaurant Délice</div>
                            <div class="campaign-status status-running">🟢 En cours</div>
                        </div>
                        <div class="campaign-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 65%"></div>
                            </div>
                            <div class="progress-text">Jour 13 / 20 • Se termine le 20/08/2025</div>
                        </div>
                        <div style="margin: 15px 0; font-size: 0.9rem; color: #666;">
                            <strong>Objectif:</strong> Promotion du nouveau menu et livraison<br>
                            <strong>Budget:</strong> 1,800,000 FCFA<br>
                            <strong>Posteurs actifs:</strong> 32/35 • <strong>Publications:</strong> 186
                        </div>
                        <div class="campaign-actions">
                            <button class="btn btn-primary">📊 Statistiques</button>
                            <button class="btn btn-success">💰 Paiements</button>
                            <button class="btn btn-warning">✏️ Modifier</button>
                            <button class="btn btn-danger">🛑 Arrêter</button>
                        </div>
                    </div>

                    <div class="campaign-card">
                        <div class="campaign-header">
                            <div class="campaign-name">🎓 Campagne École Privée Excellence</div>
                            <div class="campaign-status status-completed">✅ Terminée</div>
                        </div>
                        <div class="campaign-progress">
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: 100%"></div>
                            </div>
                            <div class="progress-text">Campagne terminée • 15 jours • Objectifs atteints à 128%</div>
                        </div>
                        <div style="margin: 15px 0; font-size: 0.9rem; color: #666;">
                            <strong>Objectif:</strong> Inscriptions pour nouvelle année scolaire<br>
                            <strong>Budget utilisé:</strong> 2,200,000 / 2,500,000 FCFA<br>
                            <strong>Résultats:</strong> 156 inscriptions • ROI: +340%
                        </div>
                        <div class="campaign-actions">
                            <button class="btn btn-success">📈 Rapport final</button>
                            <button class="btn btn-primary">📋 Détails</button>
                            <button class="btn btn-warning">🔄 Dupliquer</button>
                            <button class="btn btn-secondary">📁 Archiver</button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Modals -->
    <!-- Modal Créer Admin -->
    <div class="modal" id="createAdminModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">👥 Créer un nouvel administrateur</h2>
                <button class="close-btn" onclick="closeModal('createAdminModal')">&times;</button>
            </div>
            <form>
                <div class="form-row">
                    <div class="form-group">
                        <label>Prénom(s) <span style="color: #e74c3c;">*</span></label>
                        <input type="text" placeholder="Ex: Jean-Baptiste" required>
                    </div>
                    <div class="form-group">
                        <label>Nom de famille <span style="color: #e74c3c;">*</span></label>
                        <input type="text" placeholder="Ex: Ouédraogo" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Adresse e-mail <span style="color: #e74c3c;">*</span></label>
                    <input type="email" placeholder="admin@popspace.bf" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Rôle administrateur <span style="color: #e74c3c;">*</span></label>
                        <select required>
                            <option value="">Sélectionner un rôle</option>
                            <option value="super_admin">Super Administrateur</option>
                            <option value="admin_content">Administrateur Contenu</option>
                            <option value="admin_users">Administrateur Utilisateurs</option>
                            <option value="admin_campaigns">Administrateur Campagnes</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Mot de passe temporaire <span style="color: #e74c3c;">*</span></label>
                        <input type="password" placeholder="••••••••••" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Permissions spéciales</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 10px;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Gestion financière
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Suppression de contenu
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Accès aux statistiques avancées
                        </label>
                    </div>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('createAdminModal')" style="flex: 1;">Annuler</button>
                    <button type="submit" class="btn btn-primary" style="flex: 1;">✅ Créer l'administrateur</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Créer Parrain -->
    <div class="modal" id="createParrainModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">🎯 Créer un nouveau profil parrain</h2>
                <button class="close-btn" onclick="closeModal('createParrainModal')">&times;</button>
            </div>
            <form>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom <span style="color: #e74c3c;">*</span></label>
                        <input type="text" placeholder="Ex: Ouédraogo" required>
                    </div>
                    <div class="form-group">
                        <label>Prénom(s) <span style="color: #e74c3c;">*</span></label>
                        <input type="text" placeholder="Ex: Paul Marie" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Adresse e-mail <span style="color: #e74c3c;">*</span></label>
                    <input type="email" placeholder="paul.ouedraogo@gmail.com" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Numéro de téléphone <span style="color: #e74c3c;">*</span></label>
                        <input type="tel" placeholder="+226 70 12 34 56" required>
                    </div>
                    <div class="form-group">
                        <label>Numéro WhatsApp</label>
                        <input type="tel" placeholder="+226 70 12 34 56">
                    </div>
                </div>
                <div class="form-group">
                    <label>Code POPP généré automatiquement</label>
                    <div class="code-display" id="generatedCode">POPP2025-PAU789</div>
                    <button type="button" class="btn btn-secondary" style="margin-top: 10px; padding: 8px 15px; font-size: 12px;" onclick="generateNewCode()">🔄 Générer un nouveau code</button>
                </div>
                <div class="form-group">
                    <label>Profil du parrain</label>
                    <select>
                        <option value="">Sélectionner un profil</option>
                        <option value="influencer">Influenceur établi</option>
                        <option value="business">Entrepreneur/Commerçant</option>
                        <option value="community">Leader communautaire</option>
                        <option value="professional">Professionnel</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Secteurs d'intérêt</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Mode & Beauté
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Technologie
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Alimentation
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Éducation
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Commerce local
                        </label>
                    </div>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('createParrainModal')" style="flex: 1;">Annuler</button>
                    <button type="submit" class="btn btn-primary" style="flex: 1;">✅ Créer le parrain</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Créer Campagne -->
    <div class="modal" id="createCampaignModal">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h2 class="modal-title">🚀 Créer une nouvelle campagne</h2>
                <button class="close-btn" onclick="closeModal('createCampaignModal')">&times;</button>
            </div>
            <form>
                <div class="form-group">
                    <label>Nom de la campagne <span style="color: #e74c3c;">*</span></label>
                    <input type="text" placeholder="Ex: Campagne Mode Automne 2025" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Date de début <span style="color: #e74c3c;">*</span></label>
                        <input type="date" required>
                    </div>
                    <div class="form-group">
                        <label>Date de fin <span style="color: #e74c3c;">*</span></label>
                        <input type="date" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description et objectifs <span style="color: #e74c3c;">*</span></label>
                    <textarea rows="4" placeholder="Décrivez les objectifs de la campagne, le message à transmettre, les résultats attendus..." required></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Budget total (FCFA) <span style="color: #e74c3c;">*</span></label>
                        <input type="number" placeholder="2500000" required>
                    </div>
                    <div class="form-group">
                        <label>Budget par posteur (FCFA) <span style="color: #e74c3c;">*</span></label>
                        <input type="number" placeholder="50000" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Critères de sélection des posteurs</label>
                    <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 10px;">
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Minimum 1000 vues sur stories
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Présence sur Instagram
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Localisation Ouagadougou
                        </label>
                        <label style="display: flex; align-items: center; cursor: pointer;">
                            <input type="checkbox" style="margin-right: 8px;">
                            Posteurs actifs (derniers 30 jours)
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Instructions pour les posteurs</label>
                    <textarea rows="4" placeholder="Instructions détaillées : type de contenu, hashtags à utiliser, mentions obligatoires, timing des publications..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Type de campagne <span style="color: #e74c3c;">*</span></label>
                        <select required>
                            <option value="">Sélectionner le type</option>
                            <option value="product">Produit/Service</option>
                            <option value="brand">Notoriété de marque</option>
                            <option value="event">Événement</option>
                            <option value="seasonal">Saisonnier</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Statut initial <span style="color: #e74c3c;">*</span></label>
                        <select required>
                            <option value="draft">Brouillon</option>
                            <option value="scheduled">Programmée</option>
                            <option value="active">Active immédiatement</option>
                        </select>
                    </div>
                </div>
                <div style="display: flex; gap: 15px; margin-top: 30px;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('createCampaignModal')" style="flex: 1;">Annuler</button>
                    <button type="submit" class="btn btn-primary" style="flex: 1;">🚀 Créer la campagne</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Détails Posteur -->
    <div class="modal" id="posteurDetailsModal">
        <div class="modal-content" style="max-width: 700px;">
            <div class="modal-header">
                <h2 class="modal-title">👁️ Détails du posteur</h2>
                <button class="close-btn" onclick="closeModal('posteurDetailsModal')">&times;</button>
            </div>
            <div id="posteurDetailsContent">
                <!-- Contenu dynamique généré par JavaScript -->
            </div>
        </div>
    </div>

    <script>
        // Navigation
        function showSection(sectionId) {
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show target section
            document.getElementById(sectionId).classList.add('active');
            
            // Update navigation
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            event.currentTarget.classList.add('active');
        }

        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('active');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
        }

        // Close modals when clicking outside
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal(this.id);
                }
            });
        });

        // Posteurs tab switching
        function switchPosteurTab(tab) {
            document.querySelectorAll('#posteurs .tab').forEach(t => t.classList.remove('active'));
            event.currentTarget.classList.add('active');
            
            const titleMap = {
                'tous': '📋 Tous les posteurs',
                'attente': '⏳ Posteurs en attente',
                'desactives': '❌ Posteurs désactivés'
            };
            
            document.getElementById('posteurTableTitle').textContent = titleMap[tab];
            
            // Filter table based on tab (simulation)
            filterPosteurTable(tab);
        }

        function filterPosteurTable(filter) {
            const rows = document.querySelectorAll('#posteurTableBody tr');
            rows.forEach(row => {
                const status = row.querySelector('.status-badge');
                if (!status) return;
                
                switch(filter) {
                    case 'attente':
                        row.style.display = status.classList.contains('status-pending') ? '' : 'none';
                        break;
                    case 'desactives':
                        row.style.display = status.classList.contains('status-inactive') ? '' : 'none';
                        break;
                    default:
                        row.style.display = '';
                }
            });
        }

        // Change posteur status
        function changePosteurStatus(select, posteurId) {
            const newStatus = select.value;
            const row = select.closest('tr');
            const statusBadge = row.querySelector('.status-badge');
            
            // Update visual status
            statusBadge.className = 'status-badge';
            switch(newStatus) {
                case 'active':
                    statusBadge.classList.add('status-active');
                    statusBadge.textContent = 'Actif';
                    break;
                case 'pending':
                    statusBadge.classList.add('status-pending');
                    statusBadge.textContent = 'En Attente';
                    break;
                case 'inactive':
                    statusBadge.classList.add('status-inactive');
                    statusBadge.textContent = 'Désactivé';
                    break;
            }
            
            // Show confirmation
            const originalColor = select.style.background;
            select.style.background = '#27ae60';
            setTimeout(() => {
                select.style.background = originalColor;
            }, 1000);
            
            console.log(`Statut du posteur ${posteurId} changé vers: ${newStatus}`);
        }

        // View posteur details
        function viewPosteurDetails(posteurId) {
            const posteurData = {
                'POS001': {
                    id: 'POS001',
                    nom: 'Aminata Ouédraogo',
                    pseudo: '@aminata_bf',
                    email: 'aminata@exemple.com',
                    telephone: '+226 70 11 22 33',
                    pays: 'Burkina Faso',
                    ville: 'Ouagadougou',
                    quartier: 'Wemtenga',
                    dateInscription: '11/08/2025 14:30',
                    parrain: 'Paul Ouédraogo',
                    codePopp: 'POPP2025-PAU789',
                    profession: 'Étudiante',
                    domaine: 'Université Joseph Ki-Zerbo',
                    reseauxSociaux: {
                        snapchat: { actif: true, username: '@aminata_snap', vues: '2.3K' },
                        whatsapp: { actif: true, numero: '+226 70 11 22 33', vues: '856' },
                        instagram: { actif: true, username: '@aminata_bf', followers: '1.2K' },
                        facebook: { actif: true, profil: 'Aminata Ouédraogo', amis: '890' }
                    },
                    statut: 'En Attente'
                },
                'POS002': {
                    id: 'POS002',
                    nom: 'Ibrahim Sawadogo',
                    pseudo: '@ibrahim_show',
                    email: 'ibrahim@gmail.com',
                    telephone: '+226 75 44 55 66',
                    pays: 'Burkina Faso',
                    ville: 'Ouagadougou',
                    quartier: 'Cissin',
                    dateInscription: '08/08/2025 09:15',
                    parrain: 'Marie Sawadogo',
                    codePopp: 'POPP2025-MAR456',
                    profession: 'Entrepreneur',
                    domaine: 'Commerce et Technologie',
                    reseauxSociaux: {
                        snapchat: { actif: true, username: '@ibrahim_snap', vues: '4.1K' },
                        whatsapp: { actif: true, numero: '+226 75 44 55 66', vues: '1.2K' },
                        instagram: { actif: true, username: '@ibrahim_show', followers: '2.8K' },
                        facebook: { actif: false }
                    },
                    statut: 'Actif'
                }
            };

            const data = posteurData[posteurId];
            if (!data) return;

            const detailsHtml = `
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
                    <div>
                        <h3 style="color: #217EFD; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            👤 Informations personnelles
                        </h3>
                        <div style="background: #f8fafc; padding: 20px; border-radius: 12px; margin-bottom: 20px;">
                            <p><strong>ID:</strong> ${data.id}</p>
                            <p><strong>Nom complet:</strong> ${data.nom}</p>
                            <p><strong>Pseudonyme:</strong> ${data.pseudo}</p>
                            <p><strong>Email:</strong> ${data.email}</p>
                            <p><strong>Téléphone:</strong> ${data.telephone}</p>
                            <p><strong>Localisation:</strong> ${data.ville}, ${data.quartier} (${data.pays})</p>
                            <p><strong>Date d'inscription:</strong> ${data.dateInscription}</p>
                        </div>

                        <h3 style="color: #217EFD; margin-bottom: 15px; display: flex; align-items: center; gap: 10px;">
                            💼 Informations professionnelles
                        </h3>
                        <div style="background: #f8fafc; padding: 20px; border-radius: 12px;">
                            <p><strong>Statut:</strong> ${data.profession}</p>
                            <p><strong>Domaine:</strong> ${data.domaine}</p>
                            <p><strong>Parrain:</strong> ${data.parrain}</p>
                            <p><strong>Code POPP:</strong> <span style="font-family: monospace; background: #217EFD; color: white; padding: 4px 8px; border-radius: 4px;">${data.codePopp}</span></p>
                        </div>
                    </div>

                    <div>
                        <h3 style="color: #217EFD; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            📱 Réseaux sociaux et influence
                        </h3>
                        
                        ${data.reseauxSociaux.snapchat?.actif ? `
                        <div style="background: linear-gradient(135deg, #FFFC00, #f1c40f); padding: 15px; border-radius: 12px; margin-bottom: 15px; color: #000;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <span style="font-size: 1.5rem;">📱</span>
                                <strong>Snapchat</strong>
                            </div>
                            <p><strong>Username:</strong> ${data.reseauxSociaux.snapchat.username}</p>
                            <p><strong>Vues moyennes story:</strong> ${data.reseauxSociaux.snapchat.vues}</p>
                        </div>
                        ` : ''}

                        ${data.reseauxSociaux.whatsapp?.actif ? `
                        <div style="background: linear-gradient(135deg, #25D366, #20b358); padding: 15px; border-radius: 12px; margin-bottom: 15px; color: white;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <span style="font-size: 1.5rem;">💬</span>
                                <strong>WhatsApp</strong>
                            </div>
                            <p><strong>Numéro:</strong> ${data.reseauxSociaux.whatsapp.numero}</p>
                            <p><strong>Vues moyennes statut:</strong> ${data.reseauxSociaux.whatsapp.vues}</p>
                        </div>
                        ` : ''}

                        ${data.reseauxSociaux.instagram?.actif ? `
                        <div style="background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); padding: 15px; border-radius: 12px; margin-bottom: 15px; color: white;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <span style="font-size: 1.5rem;">📸</span>
                                <strong>Instagram</strong>
                            </div>
                            <p><strong>Username:</strong> ${data.reseauxSociaux.instagram.username}</p>
                            <p><strong>Followers:</strong> ${data.reseauxSociaux.instagram.followers}</p>
                        </div>
                        ` : ''}

                        ${data.reseauxSociaux.facebook?.actif ? `
                        <div style="background: linear-gradient(135deg, #1877F2, #166fe5); padding: 15px; border-radius: 12px; margin-bottom: 15px; color: white;">
                            <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                                <span style="font-size: 1.5rem;">👥</span>
                                <strong>Facebook</strong>
                            </div>
                            <p><strong>Profil:</strong> ${data.reseauxSociaux.facebook.profil}</p>
                            <p><strong>Amis:</strong> ${data.reseauxSociaux.facebook.amis}</p>
                        </div>
                        ` : ''}

                        <div style="background: #f8fafc; padding: 20px; border-radius: 12px; text-align: center;">
                            <h4 style="color: #217EFD; margin-bottom: 15px;">Statut actuel</h4>
                            <span class="status-badge ${data.statut === 'Actif' ? 'status-active' : data.statut === 'En Attente' ? 'status-pending' : 'status-inactive'}" style="font-size: 1.1rem; padding: 10px 20px;">
                                ${data.statut}
                            </span>
                        </div>
                    </div>
                </div>

                <div style="display: flex; gap: 15px; margin-top: 30px; justify-content: center;">
                    <button class="btn btn-success" onclick="changePosteurStatusDirect('${data.id}', 'active')">✅ Approuver</button>
                    <button class="btn btn-warning" onclick="changePosteurStatusDirect('${data.id}', 'pending')">⏳ Mettre en attente</button>
                    <button class="btn btn-danger" onclick="changePosteurStatusDirect('${data.id}', 'inactive')">❌ Désactiver</button>
                    <button class="btn btn-secondary" onclick="closeModal('posteurDetailsModal')">Fermer</button>
                </div>
            `;

            document.getElementById('posteurDetailsContent').innerHTML = detailsHtml;
            openModal('posteurDetailsModal');
        }

        function changePosteurStatusDirect(posteurId, newStatus) {
            // Simulate status change
            console.log(`Changement de statut direct pour ${posteurId}: ${newStatus}`);
            
            // Update the main table if visible
            const mainTable = document.querySelector('#posteurTableBody');
            const rows = mainTable.querySelectorAll('tr');
            rows.forEach(row => {
                const id = row.cells[0].textContent;
                if (id === `#${posteurId}`) {
                    const statusBadge = row.querySelector('.status-badge');
                    const select = row.querySelector('select');
                    
                    statusBadge.className = 'status-badge';
                    select.value = newStatus;
                    
                    switch(newStatus) {
                        case 'active':
                            statusBadge.classList.add('status-active');
                            statusBadge.textContent = 'Actif';
                            break;
                        case 'pending':
                            statusBadge.classList.add('status-pending');
                            statusBadge.textContent = 'En Attente';
                            break;
                        case 'inactive':
                            statusBadge.classList.add('status-inactive');
                            statusBadge.textContent = 'Désactivé';
                            break;
                    }
                }
            });
            
            // Show success message
            const successMsg = document.createElement('div');
            successMsg.style.cssText = `
                position: fixed; top: 20px; right: 20px; z-index: 3000;
                background: #27ae60; color: white; padding: 15px 25px;
                border-radius: 10px; font-weight: 600;
                animation: slideIn 0.3s ease-out;
            `;
            successMsg.textContent = '✅ Statut mis à jour avec succès !';
            document.body.appendChild(successMsg);
            
            setTimeout(() => {
                successMsg.remove();
            }, 3000);
            
            closeModal('posteurDetailsModal');
        }

        // Campaign tab switching
        function switchCampaignTab(tab) {
            document.querySelectorAll('#campagnes .tab').forEach(t => t.classList.remove('active'));
            event.currentTarget.classList.add('active');
            
            // Simulate different campaign views
            const campaignContent = document.getElementById('campaignContent');
            const allCampaigns = campaignContent.innerHTML;
            
            switch(tab) {
                case 'running':
                    // Show only running campaigns
                    filterCampaigns('status-running');
                    break;
                case 'completed':
                    // Show only completed campaigns
                    filterCampaigns('status-completed');
                    break;
                case 'deleted':
                    // Show deleted campaigns (empty state for demo)
                    showEmptyState('🗑️', 'Aucune campagne supprimée', 'Les campagnes supprimées apparaîtront ici');
                    break;
                default:
                    // Show all campaigns
                    campaignContent.innerHTML = allCampaigns;
            }
        }

        function filterCampaigns(statusClass) {
            const campaigns = document.querySelectorAll('.campaign-card');
            campaigns.forEach(campaign => {
                const hasStatus = campaign.querySelector('.' + statusClass);
                campaign.style.display = hasStatus ? 'block' : 'none';
            });
        }

        function showEmptyState(icon, title, description) {
            const campaignContent = document.getElementById('campaignContent');
            campaignContent.innerHTML = `
                <div class="empty-state">
                    <div class="icon">${icon}</div>
                    <h3>${title}</h3>
                    <p>${description}</p>
                </div>
            `;
        }

        // Generate new POPP code
        function generateNewCode() {
            const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
            let result = 'POPP2025-';
            for (let i = 0; i < 6; i++) {
                result += characters.charAt(Math.floor(Math.random() * characters.length));
            }
            document.getElementById('generatedCode').textContent = result;
        }

        // Search functionality (basic simulation)
        document.querySelectorAll('.search-input').forEach(input => {
            input.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const table = this.closest('.data-table').querySelector('tbody');
                if (!table) return;
                
                const rows = table.querySelectorAll('tr');
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        });

        // Form submissions (simulation)
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Show loading state
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                submitBtn.textContent = '⏳ Traitement...';
                submitBtn.disabled = true;
                
                // Simulate API call
                setTimeout(() => {
                    submitBtn.textContent = '✅ Créé avec succès !';
                    
                    setTimeout(() => {
                        // Close modal and reset form
                        const modal = this.closest('.modal');
                        if (modal) {
                            closeModal(modal.id);
                            this.reset();
                            submitBtn.textContent = originalText;
                            submitBtn.disabled = false;
                            
                            // If it's the parrain form, generate a new code
                            if (modal.id === 'createParrainModal') {
                                generateNewCode();
                            }
                        }
                    }, 1500);
                }, 2000);
            });
        });

        // Refresh vues statistics
        function refreshVuesStats() {
            const dateFilter = document.getElementById('dateFilter').value;
            const btn = event.target;
            const originalText = btn.textContent;
            
            btn.textContent = '⏳ Chargement...';
            btn.disabled = true;
            
            // Simulate API call with random data
            setTimeout(() => {
                const randomMultiplier = () => 0.8 + Math.random() * 0.4;
                
                const snapchat = Math.floor(124567 * randomMultiplier());
                const whatsapp = Math.floor(89234 * randomMultiplier());
                const instagram = Math.floor(156892 * randomMultiplier());
                const facebook = Math.floor(98456 * randomMultiplier());
                const youtube = Math.floor(67123 * randomMultiplier());
                const total = snapchat + whatsapp + instagram + facebook + youtube;
                
                document.getElementById('snapchatVues').textContent = snapchat.toLocaleString();
                document.getElementById('whatsappVues').textContent = whatsapp.toLocaleString();
                document.getElementById('instagramVues').textContent = instagram.toLocaleString();
                document.getElementById('facebookVues').textContent = facebook.toLocaleString();
                document.getElementById('youtubeVues').textContent = youtube.toLocaleString();
                document.getElementById('totalVues').textContent = total.toLocaleString();
                
                btn.textContent = originalText;
                btn.disabled = false;
                
                // Show success message
                const successMsg = document.createElement('div');
                successMsg.style.cssText = `
                    position: fixed; top: 20px; right: 20px; z-index: 3000;
                    background: #27ae60; color: white; padding: 15px 25px;
                    border-radius: 10px; font-weight: 600;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                `;
                successMsg.textContent = '✅ Statistiques actualisées !';
                document.body.appendChild(successMsg);
                
                setTimeout(() => {
                    successMsg.remove();
                }, 2000);
            }, 1000);
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Generate initial POPP code
            generateNewCode();
            
            // Set today's date as default
            const today = new Date().toISOString().split('T')[0];
            const dateFilter = document.getElementById('dateFilter');
            if (dateFilter) {
                dateFilter.value = today;
            }
            
            // Add some interactive enhancements
            document.querySelectorAll('.stat-card').forEach(card => {
                card.addEventListener('click', function() {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });
            });
        });

        // Mobile menu toggle (for responsive design)
        function toggleMobileMenu() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('mobile-open');
        }

        // Add mobile menu button if needed
        if (window.innerWidth <= 768) {
            const mobileMenuBtn = document.createElement('button');
            mobileMenuBtn.innerHTML = '☰ Menu';
            mobileMenuBtn.style.cssText = `
                position: fixed; top: 20px; left: 20px; z-index: 1001;
                background: #217EFD; color: white; border: none;
                padding: 12px 20px; border-radius: 8px; font-weight: 600;
            `;
            mobileMenuBtn.onclick = toggleMobileMenu;
            document.body.appendChild(mobileMenuBtn);
        }
    </script>
</body>
</html>
