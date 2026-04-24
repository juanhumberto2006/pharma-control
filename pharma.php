<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharma Control - Documentación</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #0f2b46;
            --primary-light: #1a4a72;
            --accent: #e63946;
            --accent-hover: #c1121f;
            --bg: #f0f2f5;
            --card: #ffffff;
            --text: #1d1d1f;
            --text-muted: #6b7280;
            --border: #e5e7eb;
            --success: #16a34a;
            --warning: #d97706;
            --info: #2563eb;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* Barra superior fija */
        .top-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(15, 43, 70, 0.97);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .top-bar .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .top-bar .brand .icon-box {
            width: 36px;
            height: 36px;
            background: var(--accent);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 16px;
        }

        .top-bar .brand span {
            color: white;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        .top-bar .brand small {
            color: rgba(255, 255, 255, 0.5);
            font-size: 11px;
            font-weight: 400;
            margin-left: 8px;
        }

        /* Botón de descarga */
        .btn-download {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--accent);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-download:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(230, 57, 70, 0.4);
        }

        .btn-download:active {
            transform: translateY(0);
        }

        .btn-download.downloading {
            background: var(--success);
            pointer-events: none;
        }

        .btn-download.downloading .btn-text {
            display: none;
        }

        .btn-download.downloading .btn-loading {
            display: inline-flex;
        }

        .btn-download .btn-loading {
            display: none;
            align-items: center;
            gap: 8px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .btn-download .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        /* Contenido principal */
        .main-content {
            margin-top: 64px;
            padding: 40px 32px 80px;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Hero de descarga */
        .download-hero {
            background: var(--card);
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 48px 40px;
            text-align: center;
            margin-bottom: 32px;
            position: relative;
            overflow: hidden;
        }

        .download-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent), var(--primary));
        }

        .download-hero .hero-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 32px;
            color: white;
            box-shadow: 0 8px 24px rgba(15, 43, 70, 0.3);
        }

        .download-hero h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 8px;
        }

        .download-hero .subtitle {
            font-size: 15px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .download-hero .version-badge {
            display: inline-block;
            background: #eff6ff;
            color: var(--info);
            font-size: 12px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            margin-bottom: 28px;
        }

        .btn-download-large {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: var(--accent);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s ease;
            box-shadow: 0 4px 16px rgba(230, 57, 70, 0.3);
        }

        .btn-download-large:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(230, 57, 70, 0.45);
        }

        .btn-download-large:active {
            transform: translateY(0);
        }

        .btn-download-large.downloading {
            background: var(--success);
            pointer-events: none;
        }

        .btn-download-large.downloading .btn-text {
            display: none;
        }

        .btn-download-large.downloading .btn-loading {
            display: inline-flex;
        }

        .btn-download-large .btn-loading {
            display: none;
            align-items: center;
            gap: 10px;
        }

        .download-hero .meta {
            display: flex;
            justify-content: center;
            gap: 32px;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
        }

        .download-hero .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .download-hero .meta-item i {
            color: var(--primary-light);
        }

        /* Documento */
        .doc-container {
            background: var(--card);
            border-radius: 16px;
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .doc-container .doc-toolbar {
            background: #f9fafb;
            border-bottom: 1px solid var(--border);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .doc-container .doc-toolbar .doc-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .doc-container .doc-toolbar .doc-label i {
            color: var(--info);
        }

        .doc-body {
            padding: 48px 56px;
            max-height: none;
        }

        /* Estilos del documento Word */
        .doc-body h1 {
            font-size: 24px;
            color: var(--primary);
            text-align: center;
            border-bottom: 3px solid var(--primary);
            padding-bottom: 12px;
            margin: 36px 0 20px;
            page-break-before: always;
        }

        .doc-body h1:first-child {
            page-break-before: avoid;
            margin-top: 0;
        }

        .doc-body h2 {
            font-size: 18px;
            color: var(--primary);
            border-bottom: 2px solid var(--info);
            padding-bottom: 6px;
            margin: 28px 0 14px;
        }

        .doc-body h3 {
            font-size: 14px;
            color: var(--primary-light);
            margin: 20px 0 10px;
        }

        .doc-body h4 {
            font-size: 12px;
            color: var(--text);
            font-weight: 700;
            margin: 16px 0 8px;
        }

        .doc-body p {
            font-size: 11px;
            line-height: 1.7;
            margin-bottom: 10px;
            color: #374151;
        }

        .doc-body ul,
        .doc-body ol {
            margin: 8px 0 12px 24px;
            font-size: 11px;
            line-height: 1.7;
            color: #374151;
        }

        .doc-body li {
            margin-bottom: 4px;
        }

        .doc-body table {
            border-collapse: collapse;
            width: 100%;
            margin: 12px 0 16px;
            font-size: 10px;
        }

        .doc-body table th {
            background: var(--primary);
            color: white;
            padding: 7px 10px;
            text-align: left;
            font-weight: 600;
        }

        .doc-body table td {
            border: 1px solid var(--border);
            padding: 5px 10px;
        }

        .doc-body table tr:nth-child(even) {
            background: #f9fafb;
        }

        .doc-body .critical {
            background-color: #fef2f2;
            color: #991b1b;
            font-weight: 700;
        }

        .doc-body .warning {
            background-color: #fffbeb;
            color: #92400e;
            font-weight: 700;
        }

        .doc-body .success {
            background-color: #f0fdf4;
            color: #166534;
            font-weight: 600;
        }

        .doc-body .danger-box {
            background: #fef2f2;
            border-left: 4px solid var(--accent);
            padding: 10px 14px;
            margin: 10px 0;
            font-size: 10px;
            line-height: 1.6;
            color: #991b1b;
        }

        .doc-body .info-box {
            background: #eff6ff;
            border-left: 4px solid var(--info);
            padding: 10px 14px;
            margin: 10px 0;
            font-size: 10px;
            line-height: 1.6;
            color: #1e40af;
        }

        .doc-body .note-box {
            background: #fffbeb;
            border-left: 4px solid var(--warning);
            padding: 10px 14px;
            margin: 10px 0;
            font-size: 10px;
            line-height: 1.6;
            color: #92400e;
        }

        .doc-body .code-block {
            background: #f3f4f6;
            border: 1px solid var(--border);
            border-left: 4px solid var(--info);
            padding: 12px 14px;
            font-family: 'Courier New', monospace;
            font-size: 9px;
            line-height: 1.5;
            margin: 10px 0;
            white-space: pre-wrap;
            word-break: break-all;
        }

        .doc-body .flow-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            padding: 8px 14px;
            margin: 6px 0;
            font-size: 10px;
            border-radius: 4px;
        }

        .doc-body .flow-arrow {
            text-align: center;
            color: var(--info);
            font-size: 16px;
            margin: 2px 0;
        }

        .doc-body .entity-diagram {
            font-family: 'Courier New', monospace;
            font-size: 8px;
            background: #f9fafb;
            padding: 14px;
            border: 1px solid var(--border);
            line-height: 1.35;
            white-space: pre;
            overflow-x: auto;
        }

        .doc-body .page-break {
            page-break-before: always;
        }

        /* Portada dentro del doc */
        .cover-section {
            text-align: center;
            padding: 80px 20px 40px;
            page-break-after: always;
        }

        .cover-section .logo-text {
            font-size: 36px;
            font-weight: 900;
            color: var(--primary);
            letter-spacing: 4px;
            margin-bottom: 12px;
        }

        .cover-section .doc-subtitle {
            font-size: 16px;
            color: var(--text-muted);
            margin-bottom: 32px;
        }

        .cover-section .doc-type-badge {
            display: inline-block;
            border: 2px solid var(--border);
            padding: 10px 36px;
            border-radius: 6px;
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 8px;
        }

        .cover-section .version-text {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 48px;
        }

        .cover-section .info-table {
            margin: 0 auto;
            width: 320px;
            text-align: left;
            border-collapse: collapse;
        }

        .cover-section .info-table td {
            padding: 6px 12px;
            border: none;
            font-size: 11px;
            color: var(--text-muted);
        }

        .cover-section .info-table td:first-child {
            font-weight: 700;
            color: var(--text);
            width: 110px;
        }

        /* TOC */
        .toc-section {
            page-break-after: always;
        }

        .toc-section h1 {
            page-break-before: avoid;
            text-align: center;
        }

        .toc-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .toc-list li {
            padding: 5px 0;
            border-bottom: 1px dotted var(--border);
            font-size: 11px;
            color: var(--text);
        }

        .toc-list li.main {
            font-weight: 700;
            margin-top: 10px;
            font-size: 12px;
            color: var(--primary);
            border-bottom: none;
        }

        .toc-list li.sub {
            padding-left: 24px;
            font-size: 10px;
            color: var(--text-muted);
        }

        /* Toast de notificación */
        .toast {
            position: fixed;
            bottom: 32px;
            right: 32px;
            background: var(--primary);
            color: white;
            padding: 14px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
            transform: translateY(120px);
            opacity: 0;
            transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
            z-index: 9999;
        }

        .toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        .toast.success {
            background: var(--success);
        }

        /* Responsivo */
        @media (max-width: 768px) {
            .top-bar {
                padding: 0 16px;
            }

            .top-bar .brand small {
                display: none;
            }

            .main-content {
                padding: 24px 16px 60px;
            }

            .download-hero {
                padding: 32px 20px;
            }

            .download-hero h1 {
                font-size: 22px;
            }

            .download-hero .meta {
                flex-direction: column;
                gap: 12px;
                align-items: center;
            }

            .doc-body {
                padding: 28px 20px;
            }

            .btn-download-large {
                padding: 14px 28px;
                font-size: 14px;
            }
        }

        /* Animación de entrada */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .download-hero {
            animation: fadeInUp 0.5s ease forwards;
        }

        .doc-container {
            animation: fadeInUp 0.5s ease 0.1s forwards;
            opacity: 0;
        }
    </style>
</head>

<body>

    <!-- Barra superior -->
    <nav class="top-bar">
        <div class="brand">
            <div class="icon-box"><i class="fas fa-capsules"></i></div>
            <span>PHARMA CONTROL <small>Documentación</small></span>
        </div>
        <button class="btn-download" id="btnTop" onclick="descargarWord()">
            <span class="btn-text"><i class="fas fa-file-word"></i> Descargar .docx</span>
            <span class="btn-loading"><span class="spinner"></span> Generando...</span>
        </button>
    </nav>

    <!-- Contenido principal -->
    <main class="main-content">

        <!-- Hero de descarga -->
        <div class="download-hero">
            <div class="hero-icon"><i class="fas fa-file-word"></i></div>
            <h1>Documentación Técnica y Funcional</h1>
            <p class="subtitle">Sistema ERP/POS para Farmacias y Droguerías</p>
            <div class="version-badge">Versión 2.0 — Marzo 2026</div>
            <br>
            <!-- En tu vista Blade -->
            <button class="btn-download-large" id="btnHero" onclick="descargarWord()">
                <span class="btn-text"><i class="fas fa-download"></i> Descargar como Word (.docx)</span>
            </button>
            <div class="meta">
                <div class="meta-item"><i class="fas fa-building"></i> DevCol — Villanueva, Bolívar</div>
                <div class="meta-item"><i class="fas fa-calendar"></i> 31 de marzo de 2026</div>
                <div class="meta-item"><i class="fas fa-file-alt"></i> 20 secciones</div>
            </div>
        </div>

        <!-- Documento -->
        <div class="doc-container">
            <div class="doc-toolbar">
                <div class="doc-label"><i class="fas fa-eye"></i> Vista previa del documento</div>
                <button class="btn-download" id="btnInline" onclick="descargarWord()">
                    <span class="btn-text"><i class="fas fa-file-word"></i> Descargar</span>
                    <span class="btn-loading"><span class="spinner"></span> ...</span>
                </button>
            </div>

            <div class="doc-body" id="docContent">

                <!-- PORTADA -->
                <div class="cover-section">
                    <div class="logo-text">PHARMA CONTROL</div>
                    <div class="doc-subtitle">Sistema ERP/POS para Farmacias y Droguerías</div>
                    <div class="doc-type-badge">Documentación Técnica y Funcional Completa</div>
                    <div class="version-text">Versión 2.0</div>
                    <table class="info-table">
                        <tr>
                            <td>Empresa:</td>
                            <td>DevCol</td>
                        </tr>
                        <tr>
                            <td>Ubicación:</td>
                            <td>Villanueva, Bolívar</td>
                        </tr>
                        <tr>
                            <td>Fecha:</td>
                            <td>31 de marzo de 2026</td>
                        </tr>
                        <tr>
                            <td>Estado:</td>
                            <td>En Desarrollo</td>
                        </tr>
                        <tr>
                            <td>Clasificación:</td>
                            <td>Interno — Confidencial</td>
                        </tr>
                    </table>
                </div>

                <!-- TABLA DE CONTENIDO -->
                <div class="toc-section">
                    <h1>TABLA DE CONTENIDO</h1>
                    <ul class="toc-list">
                        <li class="main">1. Introducción</li>
                        <li class="sub">1.1 Descripción del Sistema</li>
                        <li class="sub">1.2 Diferenciadores Clave</li>
                        <li class="sub">1.3 Problema que Resuelve</li>
                        <li class="main">2. Objetivos</li>
                        <li class="sub">2.1 Objetivo General</li>
                        <li class="sub">2.2 Objetivos Específicos</li>
                        <li class="main">3. Alcance del Sistema</li>
                        <li class="sub">3.1 Módulos Implementados</li>
                        <li class="sub">3.2 Módulos Fuera de Alcance</li>
                        <li class="main">4. Reglas de Negocio</li>
                        <li class="sub">4.1 Reglas de Venta</li>
                        <li class="sub">4.2 Reglas de Inventario</li>
                        <li class="sub">4.3 Reglas de Seguridad</li>
                        <li class="main">5. Modelo de Datos</li>
                        <li class="sub">5.1 Diagrama de Entidades</li>
                        <li class="sub">5.2 Descripción de Tablas</li>
                        <li class="sub">5.3 Relaciones entre Entidades</li>
                        <li class="main">6. Arquitectura del Sistema</li>
                        <li class="sub">6.1 Patrón MVC + Servicios</li>
                        <li class="sub">6.2 Estructura de Carpetas</li>
                        <li class="sub">6.3 Diagrama de Capas</li>
                        <li class="main">7. Tecnologías Utilizadas</li>
                        <li class="main">8. Flujos del Sistema</li>
                        <li class="sub">8.1 Flujo de Compra</li>
                        <li class="sub">8.2 Flujo de Venta (FEFO)</li>
                        <li class="sub">8.3 Flujo de Merma</li>
                        <li class="sub">8.4 Flujo de Alertas Diarias</li>
                        <li class="main">9. Roles de Usuario</li>
                        <li class="sub">9.1 Descripción de Roles</li>
                        <li class="sub">9.2 Matriz de Permisos</li>
                        <li class="main">10. Módulos Detallados</li>
                        <li class="sub">10.1 Módulo de Inventario</li>
                        <li class="sub">10.2 Módulo de Ventas (POS)</li>
                        <li class="sub">10.3 Módulo de Compras</li>
                        <li class="sub">10.4 Módulo de Mermas</li>
                        <li class="sub">10.5 Módulo de Alertas</li>
                        <li class="sub">10.6 Módulo de Reportes</li>
                        <li class="sub">10.7 Módulo de Dashboard</li>
                        <li class="main">11. Lógica FEFO</li>
                        <li class="sub">11.1 Explicación</li>
                        <li class="sub">11.2 Implementación Técnica</li>
                        <li class="main">12. Seguridad del Sistema</li>
                        <li class="sub">12.1 Autenticación y Autorización</li>
                        <li class="sub">12.2 Middleware de Bloqueo</li>
                        <li class="sub">12.3 PIN de Supervisor</li>
                        <li class="sub">12.4 Validaciones</li>
                        <li class="main">13. Requisitos</li>
                        <li class="sub">13.1 Requisitos Funcionales</li>
                        <li class="sub">13.2 Requisitos No Funcionales</li>
                        <li class="main">14. Casos de Uso</li>
                        <li class="main">15. Instalación</li>
                        <li class="main">16. Mantenimiento</li>
                        <li class="main">17. Plan de Pruebas</li>
                        <li class="main">18. Integraciones Futuras</li>
                        <li class="main">19. Glosario</li>
                        <li class="main">20. Conclusiones</li>
                    </ul>
                </div>

                <!-- SECCIÓN 1 -->
                <h1>1. INTRODUCCIÓN</h1>

                <h2>1.1 Descripción del Sistema</h2>
                <p>Pharma Control es un sistema ERP/POS (Enterprise Resource Planning / Point of Sale) especializado
                    para la gestión integral de farmacias y droguerías. A diferencia de un sistema de ventas
                    convencional, este software está diseñado específicamente para el control sanitario, la trazabilidad
                    de medicamentos y el cumplimiento de la normativa farmacéutica vigente.</p>
                <p>El sistema gestiona todo el ciclo de vida del medicamento dentro de la farmacia: desde la compra al
                    proveedor, pasando por el almacenamiento por lotes con control de vencimiento, hasta la venta al
                    público final aplicando la lógica FEFO (First Expired, First Out).</p>

                <h2>1.2 Diferenciadores Clave</h2>
                <table>
                    <tr>
                        <th>Característica</th>
                        <th>Descripción</th>
                        <th>Impacto</th>
                    </tr>
                    <tr>
                        <td><strong>Trazabilidad completa</strong></td>
                        <td>Desde la compra del medicamento hasta su venta al público</td>
                        <td>Cumplimiento legal</td>
                    </tr>
                    <tr>
                        <td><strong>Control FEFO</strong></td>
                        <td>Siempre se vende primero el lote más próximo a vencer</td>
                        <td>Reducción de mermas</td>
                    </tr>
                    <tr>
                        <td><strong>Bloqueo de vencidos</strong></td>
                        <td>Imposible vender medicamentos vencidos</td>
                        <td>Protección legal penal</td>
                    </tr>
                    <tr>
                        <td><strong>Auditoría total</strong></td>
                        <td>Cada movimiento de inventario queda registrado permanentemente</td>
                        <td>Control y transparencia</td>
                    </tr>
                    <tr>
                        <td><strong>Alertas sanitarias</strong></td>
                        <td>Sistema proactivo de alertas de vencimiento y stock bajo</td>
                        <td>Reacción anticipada</td>
                    </tr>
                    <tr>
                        <td><strong>Transacciones atómicas</strong></td>
                        <td>Las ventas son todo-o-nada, sin stock negativo</td>
                        <td>Consistencia de datos</td>
                    </tr>
                </table>

                <h2>1.3 Problema que Resuelve</h2>
                <div class="danger-box"><strong>Problema legal:</strong> La venta de medicamentos vencidos constituye un
                    delito penal en la mayoría de países latinoamericanos. Sin un sistema que bloquee automáticamente
                    esta posibilidad, la farmacia queda expuesta a sanciones penales, cierre del establecimiento y
                    demandas civiles.</div>
                <div class="danger-box"><strong>Problema operativo:</strong> Sin control FEFO, los medicamentos que
                    vencen primero se quedan en el estante mientras se venden los de vencimiento posterior, generando
                    pérdidas por merma que pueden representar hasta el 15% del inventario en farmacias sin control.
                </div>
                <div class="danger-box"><strong>Problema de trazabilidad:</strong> Si un lote presenta defectos de
                    fabricación o es retirado del mercado por la autoridad sanitaria, sin trazabilidad por lote en las
                    ventas, es imposible identificar qué clientes compraron de ese lote para notificarles.</div>

                <!-- SECCIÓN 2 -->
                <h1>2. OBJETIVOS</h1>

                <h2>2.1 Objetivo General</h2>
                <p>Desarrollar e implementar un sistema de información que permita gestionar de manera eficiente las
                    operaciones comerciales, el inventario por lotes y el control sanitario de medicamentos en
                    farmacias, garantizando la trazabilidad, seguridad y cumplimiento de la normativa vigente.</p>

                <h2>2.2 Objetivos Específicos</h2>
                <table>
                    <tr>
                        <th>#</th>
                        <th>Objetivo</th>
                        <th>Prioridad</th>
                    </tr>
                    <tr>
                        <td>OE-01</td>
                        <td>Automatizar el proceso de ventas mediante un sistema POS con lógica FEFO</td>
                        <td class="critical">P0</td>
                    </tr>
                    <tr>
                        <td>OE-02</td>
                        <td>Controlar el inventario utilizando lotes con fecha de vencimiento</td>
                        <td class="critical">P0</td>
                    </tr>
                    <tr>
                        <td>OE-03</td>
                        <td>Bloquear la venta de medicamentos vencidos o próximo a vencer sin autorización</td>
                        <td class="critical">P0</td>
                    </tr>
                    <tr>
                        <td>OE-04</td>
                        <td>Registrar y gestionar los lotes de medicamentos con trazabilidad completa</td>
                        <td class="critical">P0</td>
                    </tr>
                    <tr>
                        <td>OE-05</td>
                        <td>Generar reportes financieros y sanitarios en tiempo real</td>
                        <td class="warning">P1</td>
                    </tr>
                    <tr>
                        <td>OE-06</td>
                        <td>Garantizar la trazabilidad del producto desde su compra hasta su venta</td>
                        <td class="critical">P0</td>
                    </tr>
                    <tr>
                        <td>OE-07</td>
                        <td>Mantener un registro de auditoría de todos los movimientos de inventario</td>
                        <td class="warning">P1</td>
                    </tr>
                    <tr>
                        <td>OE-08</td>
                        <td>Implementar un sistema de alertas para vencimientos y stock bajo</td>
                        <td class="warning">P1</td>
                    </tr>
                    <tr>
                        <td>OE-09</td>
                        <td>Gestionar mermas con autorización y justificación documentada</td>
                        <td class="warning">P2</td>
                    </tr>
                    <tr>
                        <td>OE-10</td>
                        <td>Controlar compras y proveedores</td>
                        <td class="warning">P2</td>
                    </tr>
                    <tr>
                        <td>OE-11</td>
                        <td>Implementar roles de usuario con permisos diferenciados</td>
                        <td class="warning">P1</td>
                    </tr>
                    <tr>
                        <td>OE-12</td>
                        <td>Registrar PIN de supervisor para autorizar ventas riesgosas</td>
                        <td class="warning">P2</td>
                    </tr>
                </table>

                <!-- SECCIÓN 3 -->
                <h1>3. ALCANCE DEL SISTEMA</h1>

                <h2>3.1 Módulos Implementados</h2>
                <table>
                    <tr>
                        <th>Módulo</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                    </tr>
                    <tr>
                        <td>Inventario</td>
                        <td>Control de stock por lotes con lógica FEFO, movimientos, ajustes</td>
                        <td class="success">Implementado</td>
                    </tr>
                    <tr>
                        <td>Ventas (POS)</td>
                        <td>Punto de venta con escaneo de código de barras, FEFO automático</td>
                        <td class="success">Implementado</td>
                    </tr>
                    <tr>
                        <td>Compras</td>
                        <td>Gestión de órdenes de compra y recepción de mercancía</td>
                        <td class="success">Implementado</td>
                    </tr>
                    <tr>
                        <td>Proveedores</td>
                        <td>Registro y gestión de proveedores con datos de contacto</td>
                        <td class="success">Implementado</td>
                    </tr>
                    <tr>
                        <td>Mermas</td>
                        <td>Registro de pérdidas con autorización obligatoria de supervisor</td>
                        <td class="success">Implementado</td>
                    </tr>
                    <tr>
                        <td>Alertas</td>
                        <td>Sistema de alertas de vencimiento y stock bajo con niveles</td>
                        <td class="success">Implementado</td>
                    </tr>
                    <tr>
                        <td>Reportes</td>
                        <td>Informes financieros, sanitarios, Kardex por producto</td>
                        <td class="success">Implementado</td>
                    </tr>
                    <tr>
                        <td>Auditoría</td>
                        <td>Log completo de todas las acciones de usuario</td>
                        <td class="success">Implementado</td>
                    </tr>
                    <tr>
                        <td>Usuarios/Roles</td>
                        <td>Control de acceso por roles (Admin, Farmacéutico, Cajero, Almacenista)</td>
                        <td class="success">Implementado</td>
                    </tr>
                    <tr>
                        <td>Dashboard</td>
                        <td>Panel de control con indicadores clave y alertas críticas</td>
                        <td class="success">Implementado</td>
                    </tr>
                </table>

                <h2>3.2 Módulos Fuera de Alcance (Futuro)</h2>
                <table>
                    <tr>
                        <th>Módulo</th>
                        <th>Descripción</th>
                        <th>Plazo Estimado</th>
                    </tr>
                    <tr>
                        <td>Facturación Electrónica</td>
                        <td>Integración con DIAN para facturación electrónica</td>
                        <td>Fase 3</td>
                    </tr>
                    <tr>
                        <td>Sistema Contable</td>
                        <td>Integración con software contable</td>
                        <td>Fase 3</td>
                    </tr>
                    <tr>
                        <td>Aplicación Móvil</td>
                        <td>App para consultas de stock y ventas</td>
                        <td>Fase 4</td>
                    </tr>
                    <tr>
                        <td>Alertas SMS/WhatsApp</td>
                        <td>Notificaciones por mensajes fuera del sistema</td>
                        <td>Fase 3</td>
                    </tr>
                    <tr>
                        <td>Integración Laboratorios</td>
                        <td>Conexión directa con laboratorios farmacéuticos</td>
                        <td>Fase 4</td>
                    </tr>
                </table>

                <!-- SECCIÓN 4 -->
                <h1>4. REGLAS DE NEGOCIO</h1>

                <h2>4.1 Reglas de Venta</h2>
                <table>
                    <tr>
                        <th>#</th>
                        <th>Regla</th>
                        <th>Prioridad</th>
                        <th>Implementación</th>
                    </tr>
                    <tr class="critical">
                        <td>R01</td>
                        <td>NUNCA se puede vender un medicamento vencido</td>
                        <td>CRÍTICA</td>
                        <td>Middleware + Service</td>
                    </tr>
                    <tr class="critical">
                        <td>R02</td>
                        <td>Los medicamentos se venden por FEFO (primer vencimiento, primera salida)</td>
                        <td>CRÍTICA</td>
                        <td>InventoryService</td>
                    </tr>
                    <tr class="warning">
                        <td>R03</td>
                        <td>Si un lote vence en ≤7 días, requiere autorización del supervisor con PIN</td>
                        <td>ALTA</td>
                        <td>SaleService + Modal</td>
                    </tr>
                    <tr class="critical">
                        <td>R04</td>
                        <td>El precio de venta NUNCA se puede modificar desde el frontend</td>
                        <td>CRÍTICA</td>
                        <td>StoreSaleRequest</td>
                    </tr>
                    <tr class="critical">
                        <td>R05</td>
                        <td>Cada venta es una transacción atómica (todo o nada)</td>
                        <td>CRÍTICA</td>
                        <td>DB::transaction</td>
                    </tr>
                    <tr>
                        <td>R06</td>
                        <td>Descuentos mayores al 10% requieren autorización del supervisor</td>
                        <td>MEDIA</td>
                        <td>StoreSaleRequest</td>
                    </tr>
                    <tr>
                        <td>R07</td>
                        <td>La cantidad máxima por item de venta es 100 unidades</td>
                        <td>MEDIA</td>
                        <td>StoreSaleRequest</td>
                    </tr>
                    <tr>
                        <td>R08</td>
                        <td>Cada venta genera un número secuencial único por día</td>
                        <td>ALTA</td>
                        <td>SaleService</td>
                    </tr>
                </table>

                <h2>4.2 Reglas de Inventario</h2>
                <table>
                    <tr>
                        <th>#</th>
                        <th>Regla</th>
                        <th>Prioridad</th>
                        <th>Implementación</th>
                    </tr>
                    <tr class="critical">
                        <td>R09</td>
                        <td>Todo movimiento de inventario debe quedar registrado en inventory_movements</td>
                        <td>CRÍTICA</td>
                        <td>InventoryService</td>
                    </tr>
                    <tr class="critical">
                        <td>R10</td>
                        <td>El stock se controla por producto-lote (tabla product_batches)</td>
                        <td>CRÍTICA</td>
                        <td>Base de datos</td>
                    </tr>
                    <tr class="warning">
                        <td>R11</td>
                        <td>Las mermas requieren autorización de supervisor</td>
                        <td>ALTA</td>
                        <td>WasteRecord</td>
                    </tr>
                    <tr class="critical">
                        <td>R12</td>
                        <td>Lotes vencidos se marcan como estado "vencido", NUNCA se eliminan</td>
                        <td>CRÍTICA</td>
                        <td>ExpirationAlertService</td>
                    </tr>
                    <tr>
                        <td>R13</td>
                        <td>Lotes agotados se marcan como estado "agotado"</td>
                        <td>MEDIA</td>
                        <td>InventoryService</td>
                    </tr>
                    <tr class="warning">
                        <td>R14</td>
                        <td>Los lotes se actualizan automáticamente: vigente → por_vencer → vencido</td>
                        <td>ALTA</td>
                        <td>ExpirationAlertService</td>
                    </tr>
                    <tr class="warning">
                        <td>R15</td>
                        <td>Un producto puede tener múltiples lotes activos simultáneamente</td>
                        <td>ALTA</td>
                        <td>Base de datos</td>
                    </tr>
                </table>

                <h2>4.3 Reglas de Seguridad</h2>
                <table>
                    <tr>
                        <th>#</th>
                        <th>Regla</th>
                        <th>Prioridad</th>
                        <th>Implementación</th>
                    </tr>
                    <tr class="critical">
                        <td>R16</td>
                        <td>El PIN de supervisor NUNCA se valida en el frontend</td>
                        <td>CRÍTICA</td>
                        <td>SaleController</td>
                    </tr>
                    <tr class="warning">
                        <td>R17</td>
                        <td>Máximo 5 intentos de PIN por minuto (rate limiting)</td>
                        <td>ALTA</td>
                        <td>SaleController</td>
                    </tr>
                    <tr class="warning">
                        <td>R18</td>
                        <td>Todas las acciones de modificación se registran en activity_logs</td>
                        <td>ALTA</td>
                        <td>LogActivity Middleware</td>
                    </tr>
                    <tr class="warning">
                        <td>R19</td>
                        <td>Roles: Admin (total), Farmacéutico (ventas+autorizar), Cajero (solo ventas vigentes),
                            Almacenista (compras)</td>
                        <td>ALTA</td>
                        <td>Spatie Permissions</td>
                    </tr>
                    <tr>
                        <td>R20</td>
                        <td>Sesiones expiran después de 2 horas de inactividad</td>
                        <td>MEDIA</td>
                        <td>Config Laravel</td>
                    </tr>
                </table>

                <!-- SECCIÓN 5 -->
                <h1>5. MODELO DE DATOS</h1>

                <h2>5.1 Diagrama de Entidades</h2>
                <div class="entity-diagram">┌─────────────┐ ┌──────────────┐ ┌─────────────┐
                    │ suppliers │─────────→│ batches │←─────────│ products │
                    │─────────────│ 1:N │──────────────│ 1:N │─────────────│
                    │ id │ │ id │ │ id │
                    │ nombre │ │ numero_lote │ │ nombre │
                    │ ruc │ │ fecha_venc │ │ codigo_barras│
                    │ telefono │ │ precio_compra│ │ precio_venta│
                    │ email │ │ estado │ │ stock_minimo│
                    │ estado │ │ proveedor_id │ │ estado │
                    └─────────────┘ └──────┬───────┘ └──────┬──────┘
                    │ │
                    1:N │ │ 1:N
                    ┌──────┴───────┐ ┌──────┴──────┐
                    │product_batches│←─────────│sale_details │
                    │──────────────│ N:1 │─────────────│
                    │ product_id │ │ batch_id │
                    │ batch_id │ │ cantidad │
                    │ stock_actual │ │ precio_unit │
                    └──────┬───────┘ └──────┬──────┘
                    │ │
                    │ N:1 │
                    1:N │ ┌───────┴──────┐
                    ┌──────┴──────────┐ │ sales │
                    │ inventory_ │ │─────────────│
                    │ movements │ │ numero │
                    │────────────────│ │ total │
                    │ product_id │ └──────────────┘
                    │ batch_id │
                    │ tipo │ ┌──────────────┐
                    │ cant_anterior │ │waste_records │
                    │ cant_nueva │ │──────────────│
                    │ usuario_id │ │ motivo │
                    └────────────────┘ │ autorizado_por│
                    └──────────────┘
                    ┌──────────────┐ ┌──────────────┐
                    │ purchases │ 1:N │purchase_items│
                    │──────────────│─────────→│──────────────│
                    │ numero │ │ batch_id │
                    │ proveedor_id │ │ cant_recibida│
                    │ estado │ └──────────────┘
                    └──────────────┘
                    ┌──────────────┐ ┌──────────────┐
                    │ alerts │ │ activity_logs│
                    │──────────────│ │──────────────│
                    │ tipo │ │ user_id │
                    │ nivel │ │ accion │
                    │ mensaje │ │ modulo │
                    │ leida │ │ ip_address │
                    └──────────────┘ └──────────────┘</div>

                <h2>5.2 Descripción de Tablas</h2>

                <h3>products — Productos/Medicamentos</h3>
                <table>
                    <tr>
                        <th>Campo</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                    </tr>
                    <tr>
                        <td>id</td>
                        <td>BIGINT</td>
                        <td>Identificador único</td>
                    </tr>
                    <tr>
                        <td>nombre</td>
                        <td>VARCHAR(200)</td>
                        <td>Nombre del medicamento</td>
                    </tr>
                    <tr>
                        <td>codigo_barras</td>
                        <td>VARCHAR(100)</td>
                        <td>Código de barras para escaneo</td>
                    </tr>
                    <tr>
                        <td>presentacion</td>
                        <td>VARCHAR(100)</td>
                        <td>Tabletas, jarabe, crema, etc.</td>
                    </tr>
                    <tr>
                        <td>precio_venta</td>
                        <td>DECIMAL(12,2)</td>
                        <td>Precio de venta al público</td>
                    </tr>
                    <tr>
                        <td>stock_minimo</td>
                        <td>INT</td>
                        <td>Stock mínimo para alertas</td>
                    </tr>
                    <tr>
                        <td>estado</td>
                        <td>BOOLEAN</td>
                        <td>Activo/Inactivo</td>
                    </tr>
                </table>

                <h3>batches — Lotes de Medicamentos</h3>
                <table>
                    <tr>
                        <th>Campo</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th>Crítico</th>
                    </tr>
                    <tr>
                        <td>id</td>
                        <td>BIGINT</td>
                        <td>Identificador único</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>numero_lote</td>
                        <td>VARCHAR(50) UNIQUE</td>
                        <td>Número de lote del fabricante</td>
                        <td class="critical">SÍ</td>
                    </tr>
                    <tr>
                        <td>fecha_vencimiento</td>
                        <td>DATE</td>
                        <td>Fecha de vencimiento del lote</td>
                        <td class="critical">SÍ</td>
                    </tr>
                    <tr>
                        <td>fecha_fabricacion</td>
                        <td>DATE</td>
                        <td>Fecha de fabricación</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>cantidad_ingresada</td>
                        <td>INT</td>
                        <td>Cantidad original al ingresar</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>cantidad_actual</td>
                        <td>INT</td>
                        <td>Cantidad actual disponible</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>precio_compra</td>
                        <td>DECIMAL(12,2)</td>
                        <td>Precio de compra por unidad</td>
                        <td class="critical">SÍ</td>
                    </tr>
                    <tr>
                        <td>proveedor_id</td>
                        <td>BIGINT FK</td>
                        <td>Proveedor del lote</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>estado</td>
                        <td>ENUM</td>
                        <td>vigente, por_vencer, vencido, agotado</td>
                        <td class="critical">SÍ</td>
                    </tr>
                </table>

                <h3>product_batches — Relación Producto-Lote con Stock</h3>
                <div class="info-box"><strong>Nota importante:</strong> Esta tabla intermedia es fundamental porque un
                    producto puede tener múltiples lotes activos simultáneamente. El stock se controla a nivel de
                    producto-lote, no solo del producto general.</div>
                <table>
                    <tr>
                        <th>Campo</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                    </tr>
                    <tr>
                        <td>id</td>
                        <td>BIGINT</td>
                        <td>Identificador único</td>
                    </tr>
                    <tr>
                        <td>product_id</td>
                        <td>BIGINT FK</td>
                        <td>Referencia al producto</td>
                    </tr>
                    <tr>
                        <td>batch_id</td>
                        <td>BIGINT FK</td>
                        <td>Referencia al lote</td>
                    </tr>
                    <tr>
                        <td>stock_actual</td>
                        <td>INT</td>
                        <td>Stock actual de este producto en este lote</td>
                    </tr>
                    <tr>
                        <td>stock_reservado</td>
                        <td>INT</td>
                        <td>Stock reservado (futuras mejoras)</td>
                    </tr>
                </table>
                <p><strong>Constraint UNIQUE:</strong> (product_id, batch_id) — No puede haber duplicados.</p>

                <h3>inventory_movements — Auditoría de Inventario</h3>
                <div class="danger-box"><strong>OBLIGATORIO por normativa sanitaria:</strong> Cada movimiento de
                    inventario debe quedar registrado. Si no se registra en esta tabla, el movimiento no es válido.
                    Permite reconstruir el estado del inventario en cualquier punto en el tiempo.</div>
                <table>
                    <tr>
                        <th>Campo</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                    </tr>
                    <tr>
                        <td>id</td>
                        <td>BIGINT</td>
                        <td>Identificador único</td>
                    </tr>
                    <tr>
                        <td>product_id</td>
                        <td>BIGINT FK</td>
                        <td>Producto afectado</td>
                    </tr>
                    <tr>
                        <td>batch_id</td>
                        <td>BIGINT FK</td>
                        <td>Lote afectado</td>
                    </tr>
                    <tr>
                        <td>tipo</td>
                        <td>ENUM</td>
                        <td>compra, venta, ajuste_positivo, ajuste_negativo, merma, devolucion, transferencia_entrada,
                            transferencia_salida</td>
                    </tr>
                    <tr>
                        <td>cantidad_anterior</td>
                        <td>INT</td>
                        <td>Stock antes del movimiento</td>
                    </tr>
                    <tr>
                        <td>cantidad_movida</td>
                        <td>INT</td>
                        <td>Cantidad movida (positiva o negativa)</td>
                    </tr>
                    <tr>
                        <td>cantidad_nueva</td>
                        <td>INT</td>
                        <td>Stock después del movimiento</td>
                    </tr>
                    <tr>
                        <td>documento_referencia</td>
                        <td>VARCHAR(50)</td>
                        <td>Número de venta, compra o merma</td>
                    </tr>
                    <tr>
                        <td>usuario_id</td>
                        <td>BIGINT FK</td>
                        <td>Usuario que realizó el movimiento</td>
                    </tr>
                    <tr>
                        <td>motivo</td>
                        <td>VARCHAR(255)</td>
                        <td>Motivo del movimiento</td>
                    </tr>
                    <tr>
                        <td>created_at</td>
                        <td>TIMESTAMP</td>
                        <td>Fecha y hora del movimiento</td>
                    </tr>
                </table>

                <h3>sale_details — Detalle de Venta</h3>
                <div class="danger-box"><strong>CRÍTICO:</strong> El campo batch_id es obligatorio. Sin él, es imposible
                    rastrear qué cliente compró de qué lote, lo que impide realizar retiros del mercado si un lote es
                    defectuoso.</div>
                <table>
                    <tr>
                        <th>Campo</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                    </tr>
                    <tr>
                        <td>id</td>
                        <td>BIGINT</td>
                        <td>Identificador único</td>
                    </tr>
                    <tr>
                        <td>sale_id</td>
                        <td>BIGINT FK</td>
                        <td>Venta a la que pertenece</td>
                    </tr>
                    <tr>
                        <td>product_id</td>
                        <td>BIGINT FK</td>
                        <td>Producto vendido</td>
                    </tr>
                    <tr>
                        <td>batch_id</td>
                        <td>BIGINT FK</td>
                        <td>Lote del que se despachó</td>
                    </tr>
                    <tr>
                        <td>cantidad</td>
                        <td>INT</td>
                        <td>Cantidad vendida</td>
                    </tr>
                    <tr>
                        <td>precio_unitario</td>
                        <td>DECIMAL(12,2)</td>
                        <td>Precio al que se vendió</td>
                    </tr>
                    <tr>
                        <td>subtotal</td>
                        <td>DECIMAL(12,2)</td>
                        <td>Subtotal del item</td>
                    </tr>
                    <tr>
                        <td>precio_compra</td>
                        <td>DECIMAL(12,2)</td>
                        <td>Precio de compra (para calcular ganancia)</td>
                    </tr>
                </table>

                <h3>Otras Tablas</h3>
                <table>
                    <tr>
                        <th>Tabla</th>
                        <th>Propósito</th>
                        <th>Campo Clave</th>
                    </tr>
                    <tr>
                        <td>suppliers</td>
                        <td>Proveedores de medicamentos</td>
                        <td>nombre, ruc, contacto</td>
                    </tr>
                    <tr>
                        <td>purchases</td>
                        <td>Órdenes de compra</td>
                        <td>numero, proveedor_id, estado</td>
                    </tr>
                    <tr>
                        <td>purchase_items</td>
                        <td>Detalle de compras</td>
                        <td>purchase_id, batch_id, cant_recibida</td>
                    </tr>
                    <tr>
                        <td>waste_records</td>
                        <td>Registro de mermas</td>
                        <td>motivo, autorizado_por</td>
                    </tr>
                    <tr>
                        <td>alerts</td>
                        <td>Sistema de alertas</td>
                        <td>tipo, nivel, leida, resolved_at</td>
                    </tr>
                    <tr>
                        <td>activity_logs</td>
                        <td>Log de acciones de usuario</td>
                        <td>accion, modulo, ip_address</td>
                    </tr>
                    <tr>
                        <td>users</td>
                        <td>Usuarios del sistema</td>
                        <td>pin_supervisor (campo agregado)</td>
                    </tr>
                </table>

                <!-- SECCIÓN 6 -->
                <h1>6. ARQUITECTURA DEL SISTEMA</h1>

                <h2>6.1 Patrón MVC + Servicios</h2>
                <p>El sistema sigue el patrón MVC (Modelo - Vista - Controlador) reforzado con una capa de Servicios de
                    Negocio. Esta capa adicional es fundamental para:</p>
                <ul>
                    <li>Centralizar la lógica de negocio compleja (FEFO, transacciones atómicas)</li>
                    <li>Evitar controladores gigantes con lógica embebida</li>
                    <li>Permitir reutilización de lógica entre diferentes controladores</li>
                    <li>Facilitar las pruebas unitarias</li>
                </ul>

                <h2>6.2 Estructura de Carpetas</h2>
                <div class="code-block">pharma-control/
                    ├── app/
                    │ ├── Console/
                    │ │ ├── Commands/
                    │ │ │ ├── VerificarVencimientos.php
                    │ │ │ └── VerificarStockBajo.php
                    │ │ └── Kernel.php
                    │ ├── Http/
                    │ │ ├── Controllers/
                    │ │ │ ├── DashboardController.php
                    │ │ │ ├── SaleController.php
                    │ │ │ ├── BatchController.php
                    │ │ │ ├── PurchaseController.php
                    │ │ │ ├── WasteRecordController.php
                    │ │ │ ├── AlertController.php
                    │ │ │ ├── InventoryController.php
                    │ │ │ └── ReportController.php
                    │ │ ├── Middleware/
                    │ │ │ ├── BlockExpiredProducts.php
                    │ │ │ └── LogActivity.php
                    │ │ └── Requests/
                    │ │ └── StoreSaleRequest.php
                    │ ├── Models/
                    │ │ ├── Product.php
                    │ │ ├── Batch.php
                    │ │ ├── ProductBatch.php
                    │ │ ├── Sale.php
                    │ │ ├── SaleDetail.php
                    │ │ ├── InventoryMovement.php
                    │ │ ├── Purchase.php
                    │ │ ├── PurchaseItem.php
                    │ │ ├── Supplier.php
                    │ │ ├── WasteRecord.php
                    │ │ ├── Alert.php
                    │ │ ├── ActivityLog.php
                    │ │ └── User.php
                    │ └── Services/
                    │ ├── InventoryService.php
                    │ ├── SaleService.php
                    │ └── ExpirationAlertService.php
                    ├── database/
                    │ └── migrations/
                    │ ├── *_create_suppliers_table.php
                    │ ├── *_alter_batches_table.php
                    │ ├── *_create_product_batches_table.php
                    │ ├── *_create_inventory_movements_table.php
                    │ ├── *_alter_sale_details_table.php
                    │ ├── *_create_alerts_table.php
                    │ ├── *_create_purchases_table.php
                    │ ├── *_create_purchase_items_table.php
                    │ ├── *_create_waste_records_table.php
                    │ ├── *_create_activity_logs_table.php
                    │ └── *_add_pin_supervisor_to_users_table.php
                    ├── resources/
                    │ └── views/
                    │ ├── dashboard.blade.php
                    │ ├── sales/pos.blade.php
                    │ └── layouts/app.blade.php
                    └── routes/
                    └── web.php</div>

                <h2>6.3 Diagrama de Capas</h2>
                <div class="flow-box"><strong>Capa de Presentación (Vistas Blade)</strong> — Dashboard, POS,
                    Formularios, Reportes</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box"><strong>Capa de Controladores</strong> — Reciben requests, delegan a servicios,
                    retornan respuestas</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box"><strong>Capa de Validación (Form Requests)</strong> — StoreSaleRequest valida
                    datos antes de llegar al servicio</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box"><strong>Capa de Middleware</strong> — BlockExpiredProducts (bloquea vencidos) +
                    LogActivity (registra acciones)</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box"><strong>Capa de Servicios de Negocio</strong> — InventoryService (FEFO, stock) +
                    SaleService (transacciones) + ExpirationAlertService (alertas)</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box"><strong>Capa de Modelos (Eloquent ORM)</strong> — Product, Batch, ProductBatch,
                    Sale, InventoryMovement, etc.</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box"><strong>Capa de Base de Datos (MySQL 8.0)</strong> — Tablas con foreign keys,
                    índices, constraints</div>

                <!-- SECCIÓN 7 -->
                <h1>7. TECNOLOGÍAS UTILIZADAS</h1>
                <table>
                    <tr>
                        <th>Componente</th>
                        <th>Tecnología</th>
                        <th>Versión</th>
                        <th>Propósito</th>
                    </tr>
                    <tr>
                        <td>Backend</td>
                        <td>Laravel</td>
                        <td>10.x</td>
                        <td>Framework PHP principal</td>
                    </tr>
                    <tr>
                        <td>Lenguaje</td>
                        <td>PHP</td>
                        <td>8.2+</td>
                        <td>Lenguaje de programación</td>
                    </tr>
                    <tr>
                        <td>Frontend</td>
                        <td>Blade</td>
                        <td>—</td>
                        <td>Motor de plantillas</td>
                    </tr>
                    <tr>
                        <td>CSS Framework</td>
                        <td>TailwindCSS</td>
                        <td>3.x</td>
                        <td>Estilos y diseño responsive</td>
                    </tr>
                    <tr>
                        <td>Base de Datos</td>
                        <td>MySQL</td>
                        <td>8.0+</td>
                        <td>Almacenamiento de datos</td>
                    </tr>
                    <tr>
                        <td>ORM</td>
                        <td>Eloquent</td>
                        <td>—</td>
                        <td>Mapeo objeto-relacional</td>
                    </tr>
                    <tr>
                        <td>Gráficos</td>
                        <td>Chart.js</td>
                        <td>4.x</td>
                        <td>Gráficas en el dashboard</td>
                    </tr>
                    <tr>
                        <td>Roles</td>
                        <td>Spatie Laravel Permission</td>
                        <td>5.x</td>
                        <td>Control de acceso por roles</td>
                    </tr>
                    <tr>
                        <td>Autenticación</td>
                        <td>Laravel Session</td>
                        <td>—</td>
                        <td>Sesiones de usuario</td>
                    </tr>
                    <tr>
                        <td>Task Scheduler</td>
                        <td>Laravel Scheduler</td>
                        <td>—</td>
                        <td>Tareas programadas (cron)</td>
                    </tr>
                    <tr>
                        <td>Control de Versiones</td>
                        <td>Git + GitHub</td>
                        <td>—</td>
                        <td>Control de versiones</td>
                    </tr>
                    <tr>
                        <td>Dependencias PHP</td>
                        <td>Composer</td>
                        <td>2.x</td>
                        <td>Gestor de paquetes PHP</td>
                    </tr>
                    <tr>
                        <td>Dependencias JS</td>
                        <td>NPM</td>
                        <td>9.x</td>
                        <td>Gestor de paquetes frontend</td>
                    </tr>
                </table>

                <!-- SECCIÓN 8 -->
                <h1>8. FLUJOS DEL SISTEMA</h1>

                <h2>8.1 Flujo de Compra</h2>
                <div class="flow-box">1. Seleccionar proveedor registrado en el sistema</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">2. Crear orden de compra con los productos solicitados</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">3. Estado: PENDIENTE — Esperar recepción de mercancía</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">4. Recibir mercancía — Verificar cantidades y fechas de vencimiento</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">5. Crear lote(s) con número de lote, fecha vencimiento, precio compra</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">6. Crear registro(s) en product_batches con stock inicial</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">7. Registrar movimiento de inventario (tipo: compra)</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">8. Actualizar estado de la orden: RECIBIDA o RECIBIDA PARCIAL</div>

                <h2>8.2 Flujo de Venta (FEFO)</h2>
                <div class="flow-box">1. Cliente llega al punto de venta</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">2. Cajero escanea código de barras o busca producto por nombre</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">3. Sistema muestra producto con precio de la BD (NO editable)</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">4. Sistema busca lotes vigentes ordenados por FEFO (vencimiento ascendente)</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">5. ¿El lote FEFO está vencido? → SÍ: BLOQUEAR VENTA / NO: Continuar</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">6. ¿El lote FEFO vence en ≤7 días? → SÍ: Solicitar PIN supervisor / NO: Continuar
                </div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">7. Iniciar transacción atómica (DB::transaction)</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">8. Descontar stock del lote(s) seleccionado(s) por FEFO</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">9. Registrar movimiento de inventario (tipo: venta) con anterior/movido/nuevo
                </div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">10. Crear detalle de venta con batch_id (TRAZABILIDAD)</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">11. Calcular total, aplicar descuento si aplica</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">12. Confirmar transacción — Generar número de venta secuencial</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">13. Registrar en activity_log — Mostrar comprobante</div>

                <h2>8.3 Flujo de Merma</h2>
                <div class="flow-box">1. Usuario detecta producto dañado, vencido o deteriorado</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">2. Accede al módulo de Mermas en el sistema</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">3. Selecciona producto y lote, ingresa cantidad y motivo</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">4. Si motivo = vencido/dañado → Sistema solicita PIN de supervisor</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">5. Supervisor ingresa PIN (validado en backend con rate limiting)</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">6. Transacción atómica: Descontar stock + Registrar movimiento tipo "merma"</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">7. Crear registro en waste_records con autorizado_por</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">8. Generar alerta de merma + Registrar en activity_log</div>

                <h2>8.4 Flujo de Alertas Diarias</h2>
                <div class="flow-box">1. Cron job se ejecuta todos los días a las 6:00 AM</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">2. Buscar lotes con fecha_vencimiento ≤ hoy y estado = vigente</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">3. Marcar como estado "vencido" → Si tiene stock: Alerta CRÍTICA</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">4. Buscar lotes que vencen en ≤7 días → Alerta CRÍTICA + estado "por_vencer"</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">5. Buscar lotes que vencen en 8-30 días → Alerta ADVERTENCIA + estado "por_vencer"
                </div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">6. Buscar lotes que vencen en 31-90 días → Alerta INFO</div>
                <div class="flow-arrow">↓</div>
                <div class="flow-box">7. A las 6:30 AM: Buscar productos con stock < stock_minimo → Alerta
                        ADVERTENCIA</div>
                        <div class="flow-arrow">↓</div>
                        <div class="flow-box">8. Registrar resultados en log del sistema</div>

                        <!-- SECCIÓN 9 -->
                        <h1>9. ROLES DE USUARIO</h1>

                        <h2>9.1 Descripción de Roles</h2>
                        <table>
                            <tr>
                                <th>Rol</th>
                                <th>Descripción</th>
                                <th>Ejemplo</th>
                            </tr>
                            <tr>
                                <td><strong>Administrador</strong></td>
                                <td>Acceso total a todos los módulos, configuración del sistema, gestión de usuarios y
                                    roles</td>
                                <td>Dueño de la farmacia</td>
                            </tr>
                            <tr>
                                <td><strong>Farmacéutico</strong></td>
                                <td>Puede realizar ventas, autorizar ventas riesgosas con PIN, gestionar mermas, ver
                                    reportes</td>
                                <td>Farmacéutico titular</td>
                            </tr>
                            <tr>
                                <td><strong>Cajero</strong></td>
                                <td>Solo puede vender productos vigentes. No puede autorizar nada ni ver reportes
                                    financieros</td>
                                <td>Empleado de caja</td>
                            </tr>
                            <tr>
                                <td><strong>Almacenista</strong></td>
                                <td>Solo puede manejar compras, recepciones y ajustes de inventario. No vende</td>
                                <td>Persona de bodega</td>
                            </tr>
                        </table>

                        <h2>9.2 Matriz de Permisos</h2>
                        <table>
                            <tr>
                                <th>Funcionalidad</th>
                                <th>Admin</th>
                                <th>Farmacéutico</th>
                                <th>Cajero</th>
                                <th>Almacenista</th>
                            </tr>
                            <tr>
                                <td>Dashboard completo</td>
                                <td>✅</td>
                                <td>✅</td>
                                <td>✅ (parcial)</td>
                                <td>❌</td>
                            </tr>
                            <tr>
                                <td>Nueva venta</td>
                                <td>✅</td>
                                <td>✅</td>
                                <td>✅</td>
                                <td>❌</td>
                            </tr>
                            <tr>
                                <td>Vender producto próximo a vencer (≤7 días)</td>
                                <td>✅</td>
                                <td>✅ (con PIN)</td>
                                <td>❌</td>
                                <td>❌</td>
                            </tr>
                            <tr>
                                <td>Anular venta</td>
                                <td>✅</td>
                                <td>✅</td>
                                <td>❌</td>
                                <td>❌</td>
                            </tr>
                            <tr>
                                <td>Gestionar productos</td>
                                <td>✅</td>
                                <td>✅</td>
                                <td>❌</td>
                                <td>❌</td>
                            </tr>
                            <tr>
                                <td>Gestionar lotes</td>
                                <td>✅</td>
                                <td>✅</td>
                                <td>❌</td>
                                <td>✅ (lectura)</td>
                            </tr>
                            <tr>
                                <td>Registrar compra</td>
                                <td>✅</td>
                                <td>❌</td>
                                <td>❌</td>
                                <td>✅</td>
                            </tr>
                            <tr>
                                <td>Recibir mercancía</td>
                                <td>✅</td>
                                <td>❌</td>
                                <td>❌</td>
                                <td>✅</td>
                            </tr>
                            <tr>
                                <td>Registrar merma</td>
                                <td>✅</td>
                                <td>✅ (con PIN)</td>
                                <td>❌</td>
                                <td>✅ (solicitar)</td>
                            </tr>
                            <tr>
                                <td>Ajustes de inventario</td>
                                <td>✅</td>
                                <td>❌</td>
                                <td>❌</td>
                                <td>✅ (con autorización)</td>
                            </tr>
                            <tr>
                                <td>Ver reportes</td>
                                <td>✅ (todos)</td>
                                <td>✅ (sanitarios)</td>
                                <td>❌</td>
                                <td>✅ (inventario)</td>
                            </tr>
                            <tr>
                                <td>Gestionar usuarios</td>
                                <td>✅</td>
                                <td>❌</td>
                                <td>❌</td>
                                <td>❌</td>
                            </tr>
                            <tr>
                                <td>Configuración del sistema</td>
                                <td>✅</td>
                                <td>❌</td>
                                <td>❌</td>
                                <td>❌</td>
                            </tr>
                        </table>

                        <!-- SECCIÓN 10 -->
                        <h1>10. MÓDULOS DETALLADOS</h1>

                        <h2>10.1 Módulo de Inventario</h2>
                        <p>Gestiona la entrada, salida y control de medicamentos por lotes. Es el corazón del sistema y
                            el módulo más crítico desde el punto de vista sanitario.</p>
                        <h4>Funcionalidades principales:</h4>
                        <ul>
                            <li>Control de stock por producto-lote (no solo por producto)</li>
                            <li>Lógica FEFO automática para selección de lotes en ventas</li>
                            <li>Registro obligatorio de todos los movimientos (auditoría)</li>
                            <li>Ajustes positivos y negativos de inventario con justificación</li>
                            <li>Cálculo automático de días para vencer por lote</li>
                            <li>Actualización automática de estados de lotes (vigente/por_vencer/vencido/agotado)</li>
                            <li>Consulta Kardex por producto (historial completo de movimientos)</li>
                        </ul>
                        <h4>Componentes técnicos:</h4>
                        <ul>
                            <li><strong>InventoryService:</strong> Servicio central con lógica FEFO,
                                descuento/incremento de stock, registro de mermas</li>
                            <li><strong>ProductBatch Model:</strong> Con scopes vigentes(), conStock(), fefo()</li>
                            <li><strong>InventoryMovement Model:</strong> Registro de auditoría con 8 tipos de
                                movimiento</li>
                        </ul>

                        <h2>10.2 Módulo de Ventas (POS)</h2>
                        <p>Punto de venta optimizado para velocidad de atención pero sin comprometer la seguridad
                            sanitaria.</p>
                        <h4>Funcionalidades principales:</h4>
                        <ul>
                            <li>Búsqueda de productos por código de barras (escaneo) o nombre</li>
                            <li>Solo muestra productos con stock vigente disponible</li>
                            <li>Visualización del lote FEFO que se despachará (con días para vencer)</li>
                            <li>Código de colores: verde (vigente), amarillo (≤30 días), rojo (≤7 días)</li>
                            <li>Bloqueo automático de productos vencidos (middleware)</li>
                            <li>Modal de autorización con PIN para productos próximos a vencer (≤7 días)</li>
                            <li>El precio NUNCA es editable desde el frontend</li>
                            <li>Transacción atómica: si algo falla, todo se revierte</li>
                            <li>Generación de número de venta secuencial por día</li>
                            <li>Anulación de venta con reversión automática de stock</li>
                            <li>Cada detalle de venta registra el batch_id (trazabilidad)</li>
                        </ul>
                        <h4>Componentes técnicos:</h4>
                        <ul>
                            <li><strong>SaleService:</strong> procesarVenta() con DB::transaction,
                                validarVencimientos(), anularVenta()</li>
                            <li><strong>StoreSaleRequest:</strong> Validación completa incluyendo verificación de stock
                                y coincidencia de precio</li>
                            <li><strong>BlockExpiredProducts Middleware:</strong> Bloquea antes de llegar al controlador
                            </li>
                            <li><strong>SaleController:</strong> verificarPinSupervisor() con rate limiting (5
                                intentos/minuto)</li>
                        </ul>

                        <h2>10.3 Módulo de Compras</h2>
                        <p>Gestiona las órdenes de compra a proveedores y la recepción de mercancía con creación
                            automática de lotes.</p>
                        <h4>Funcionalidades principales:</h4>
                        <ul>
                            <li>Registro de órdenes de compra con número secuencial</li>
                            <li>Asociación con proveedor registrado</li>
                            <li>Recepción parcial o total de mercancía</li>
                            <li>Creación automática de lotes al recibir (con número de lote y vencimiento)</li>
                            <li>Creación automática de registros en product_batches</li>
                            <li>Registro automático de movimiento de inventario tipo "compra"</li>
                            <li>Estados: pendiente, recibida_parcial, recibida, cancelada</li>
                        </ul>

                        <h2>10.4 Módulo de Mermas</h2>
                        <p>Registro controlado de pérdidas de inventario con autorización obligatoria y justificación
                            documentada.</p>
                        <h4>Funcionalidades principales:</h4>
                        <ul>
                            <li>Registro de merma por producto y lote específico</li>
                            <li>Motivos: vencido, dañado, deteriorado, error de ingreso, robo/hurto, otro</li>
                            <li>Autorización obligatoria de supervisor mediante PIN</li>
                            <li>Desconto automático de stock dentro de transacción atómica</li>
                            <li>Registro automático de movimiento tipo "merma"</li>
                            <li>Generación automática de alerta</li>
                            <li>Registro en log de actividades</li>
                        </ul>

                        <h2>10.5 Módulo de Alertas</h2>
                        <p>Sistema proactivo de notificaciones sobre situaciones que requieren atención.</p>
                        <h4>Niveles de alerta:</h4>
                        <table>
                            <tr>
                                <th>Nivel</th>
                                <th>Color UI</th>
                                <th>Cuándo se genera</th>
                                <th>Ejemplo</th>
                            </tr>
                            <tr class="critical">
                                <td>CRÍTICO</td>
                                <td>Rojo pulsante</td>
                                <td>Lote vencido con stock, vence en ≤7 días</td>
                                <td>"LOTE VENCIDO CON STOCK: L-2024-001"</td>
                            </tr>
                            <tr class="warning">
                                <td>ADVERTENCIA</td>
                                <td>Amarillo</td>
                                <td>Vence en 8-30 días, stock bajo</td>
                                <td>"Vence en 15 días: L-2024-003"</td>
                            </tr>
                            <tr>
                                <td>INFO</td>
                                <td>Verde</td>
                                <td>Vence en 31-90 días, lote vencido sin stock</td>
                                <td>"Vence en 45 días: L-2024-005"</td>
                            </tr>
                        </table>
                        <h4>Funcionalidades:</h4>
                        <ul>
                            <li>Generación automática por tareas programadas (diario 6:00 AM y 6:30 AM)</li>
                            <li>Contador de alertas no leídas en el dashboard</li>
                            <li>Marca individual o masiva como leídas</li>
                            <li>Resolución de alertas con fecha de resolución</li>
                            <li>Visualización con prioridad (críticas primero)</li>
                        </ul>

                        <h2>10.6 Módulo de Reportes</h2>
                        <table>
                            <tr>
                                <th>Reporte</th>
                                <th>Descripción</th>
                                <th>Formato</th>
                            </tr>
                            <tr>
                                <td>Ventas diarias/semanales/mensuales</td>
                                <td>Resumen de ventas por período con desglose por método de pago</td>
                                <td>PDF / Excel</td>
                            </tr>
                            <tr>
                                <td>Vencimientos por período</td>
                                <td>Lotes que vencen en los próximos 30, 60, 90 días</td>
                                <td>PDF</td>
                            </tr>
                            <tr>
                                <td>Mermas</td>
                                <td>Registro de todas las mermas con motivo y autorización</td>
                                <td>PDF</td>
                            </tr>
                            <tr>
                                <td>Kardex por producto</td>
                                <td>Historial completo de movimientos de un producto específico</td>
                                <td>PDF</td>
                            </tr>
                            <tr>
                                <td>Stock bajo</td>
                                <td>Productos con stock actual menor al mínimo configurado</td>
                                <td>PDF / Excel</td>
                            </tr>
                            <tr>
                                <td>Profit por venta</td>
                                <td>Ganancia por venta calculada con precio_compra vs precio_venta</td>
                                <td>Excel</td>
                            </tr>
                        </table>

                        <h2>10.7 Módulo de Dashboard</h2>
                        <p>Panel de control con indicadores clave del estado del sistema en tiempo real.</p>
                        <h4>Indicadores mostrados:</h4>
                        <ul>
                            <li>Ventas hoy (total en COP + número de transacciones)</li>
                            <li>Ventas del mes acumuladas</li>
                            <li>Productos activos (con indicador de cuántos con stock bajo)</li>
                            <li>Alertas no leídas (con indicador de cuántas críticas)</li>
                            <li>Gráfico de ventas semanales (Chart.js)</li>
                            <li>Lista de lotes críticos (próximos a vencer con stock)</li>
                            <li>Tabla de productos con stock bajo</li>
                            <li>Últimas 5 ventas realizadas</li>
                            <li>Alertas de emergencia (lotes vencidos con stock) con animación pulsante</li>
                            <li>Accesos rápidos a módulos principales</li>
                        </ul>

                        <!-- SECCIÓN 11 -->
                        <h1>11. LÓGICA FEFO (First Expired, First Out)</h1>

                        <h2>11.1 Explicación</h2>
                        <p>FEFO significa "Primero en Vencer, Primero en Salir". A diferencia del FIFO (Primero en
                            Entrar, Primero en Salir) que usan los sistemas de ventas convencionales, en farmacia se
                            debe vender primero el lote que vence antes, independientemente de cuándo llegó al
                            inventario.</p>

                        <div class="info-box"><strong>Ejemplo práctico:</strong> Si el lote A llegó en enero y vence en
                            agosto, y el lote B llegó en marzo y vence en junio, el sistema debe vender primero el lote
                            B (vence en junio) aunque llegó después. Si se usara FIFO, se vendería primero el lote A, y
                            el lote B podría vencerse en el estante.</div>

                        <h2>11.2 Implementación Técnica</h2>
                        <p>La lógica FEFO se implementa en el método <strong>obtenerLotesParaVenta()</strong> del
                            InventoryService:</p>
                        <div class="code-block">1. Filtrar product_batches donde product_id = X y stock_actual > 0
                            2. JOIN con batches WHERE estado = 'vigente' AND fecha_vencimiento > NOW()
                            3. ORDER BY batches.fecha_vencimiento ASC ← Esta es la clave del FEFO
                            4. LOCK FOR UPDATE ← Prevenir race conditions
                            5. Iterar lotes tomando stock hasta completar la cantidad solicitada
                            6. Si después de iterar todos los lotes queda cantidad restante → EXCEPCIÓN: Stock
                            insuficiente</div>

                        <div class="note-box"><strong>Nota:</strong> Si un producto requiere 50 unidades y el lote más
                            próximo a vencer solo tiene 20, el sistema toma 20 de ese lote y los 30 restantes del
                            siguiente lote más próximo a vencer. Esto se registra como múltiples items en sale_details,
                            cada uno con su propio batch_id.</div>

                        <!-- SECCIÓN 12 -->
                        <h1>12. SEGURIDAD DEL SISTEMA</h1>

                        <h2>12.1 Autenticación y Autorización</h2>
                        <ul>
                            <li>Autenticación basada en sesiones de Laravel</li>
                            <li>Control de acceso por roles usando Spatie Laravel Permission</li>
                            <li>Cada ruta está protegida por middleware de permisos</li>
                            <li>Sesiones expiran después de 2 horas de inactividad</li>
                            <li>Contraseñas encriptadas con bcrypt</li>
                        </ul>

                        <h2>12.2 Middleware de Bloqueo</h2>
                        <p>El middleware <strong>BlockExpiredProducts</strong> se ejecuta ANTES de que la petición
                            llegue al controlador. Verifica que todos los productos en una venta tengan stock vigente
                            suficiente (no vencido). Si detecta un problema, retorna un error 403 sin procesar nada.</p>

                        <h2>12.3 PIN de Supervisor</h2>
                        <div class="danger-box"><strong>REGLA DE ORO:</strong> El PIN NUNCA se valida en el frontend.
                            Siempre se envía al backend (SaleController::verificarPinSupervisor) donde se valida contra
                            la base de datos con rate limiting de 5 intentos por minuto por dirección IP.</div>
                        <h4>Flujo del PIN:</h4>
                        <ol>
                            <li>Frontend muestra modal solicitando PIN de 4 dígitos</li>
                            <li>Frontend envía PIN al endpoint POST /ventas/verificar-pin</li>
                            <li>Backend verifica intentos por IP en cache (máximo 5/minuto)</li>
                            <li>Si excedido → retorna 429 (Too Many Requests)</li>
                            <li>Backend busca usuario con ese PIN y rol farmacéutico/admin</li>
                            <li>Si encontrado → retorna supervisor_id y nombre</li>
                            <li>Si no encontrado → incrementa contador, retorna 401</li>
                            <li>Frontend recibe supervisor_id y lo incluye en la petición de venta</li>
                        </ol>

                        <h2>12.4 Validaciones</h2>
                        <p>El StoreSaleRequest implementa validaciones en múltiples capas:</p>
                        <ul>
                            <li><strong>Reglas base:</strong> Tipos de datos requeridos, rangos, existencia de IDs</li>
                            <li><strong>Validación de stock:</strong> Verifica stock vigente suficiente por cada item
                            </li>
                            <li><strong>Validación de precio:</strong> Compara precio enviado vs precio en BD (detecta
                                manipulación)</li>
                            <li><strong>Validación de descuento:</strong> Descuentos >10% requieren autorización</li>
                            <li><strong>Mensajes personalizados:</strong> En español, claros para el usuario final</li>
                        </ul>

                        <!-- SECCIÓN 13 -->
                        <h1>13. REQUISITOS</h1>

                        <h2>13.1 Requisitos Funcionales</h2>
                        <table>
                            <tr>
                                <th>Código</th>
                                <th>Requisito</th>
                                <th>Prioridad</th>
                            </tr>
                            <tr>
                                <td>RF-01</td>
                                <td>El sistema debe permitir registrar medicamentos con todos sus datos</td>
                                <td>Alta</td>
                            </tr>
                            <tr>
                                <td>RF-02</td>
                                <td>El sistema debe permitir registrar lotes con número, vencimiento y precio de compra
                                </td>
                                <td>Crítica</td>
                            </tr>
                            <tr>
                                <td>RF-03</td>
                                <td>El sistema debe impedir ventas de medicamentos vencidos mediante bloqueo automático
                                </td>
                                <td>Crítica</td>
                            </tr>
                            <tr>
                                <td>RF-04</td>
                                <td>El sistema debe aplicar lógica FEFO al seleccionar lotes para venta</td>
                                <td>Crítica</td>
                            </tr>
                            <tr>
                                <td>RF-05</td>
                                <td>El sistema debe registrar cada movimiento de inventario con quién, cuándo y por qué
                                </td>
                                <td>Crítica</td>
                            </tr>
                            <tr>
                                <td>RF-06</td>
                                <td>El sistema debe requerir autorización con PIN para vender medicamentos próximos a
                                    vencer (≤7 días)</td>
                                <td>Alta</td>
                            </tr>
                            <tr>
                                <td>RF-07</td>
                                <td>El sistema debe generar reportes diarios de ventas y vencimientos</td>
                                <td>Alta</td>
                            </tr>
                            <tr>
                                <td>RF-08</td>
                                <td>El sistema debe permitir registrar mermas con autorización documentada</td>
                                <td>Alta</td>
                            </tr>
                            <tr>
                                <td>RF-09</td>
                                <td>El sistema debe verificar vencimientos automáticamente todos los días</td>
                                <td>Alta</td>
                            </tr>
                            <tr>
                                <td>RF-10</td>
                                <td>El sistema debe permitir anular ventas con reversión automática de stock</td>
                                <td>Media</td>
                            </tr>
                            <tr>
                                <td>RF-11</td>
                                <td>El sistema debe registrar en cada detalle de venta el lote del que se despachó</td>
                                <td>Crítica</td>
                            </tr>
                            <tr>
                                <td>RF-12</td>
                                <td>El sistema debe limitar los intentos de PIN de supervisor a 5 por minuto</td>
                                <td>Alta</td>
                            </tr>
                        </table>

                        <h2>13.2 Requisitos No Funcionales</h2>
                        <table>
                            <tr>
                                <th>Código</th>
                                <th>Requisito</th>
                                <th>Métrica</th>
                            </tr>
                            <tr>
                                <td>RNF-01</td>
                                <td>Rendimiento de ventas</td>
                                <td>Respuesta menor a 2 segundos en proceso de venta</td>
                            </tr>
                            <tr>
                                <td>RNF-02</td>
                                <td>Disponibilidad</td>
                                <td>99% uptime en horario de operación (7am - 10pm)</td>
                            </tr>
                            <tr>
                                <td>RNF-03</td>
                                <td>Seguridad de contraseñas</td>
                                <td>Encriptación bcrypt, mínimo 8 caracteres</td>
                            </tr>
                            <tr>
                                <td>RNF-04</td>
                                <td>Concurrencia</td>
                                <td>Transacciones atómicas con lockForUpdate</td>
                            </tr>
                            <tr>
                                <td>RNF-05</td>
                                <td>Auditoría</td>
                                <td>100% de acciones de modificación registradas</td>
                            </tr>
                            <tr>
                                <td>RNF-06</td>
                                <td>Compatibilidad</td>
                                <td>Chrome, Firefox, Edge (últimas 2 versiones)</td>
                            </tr>
                            <tr>
                                <td>RNF-07</td>
                                <td>Backup</td>
                                <td>Backup automático diario de base de datos</td>
                            </tr>
                            <tr>
                                <td>RNF-08</td>
                                <td>Mantenibilidad</td>
                                <td>Código con Services para separar lógica de negocio</td>
                            </tr>
                        </table>

                        <!-- SECCIÓN 14 -->
                        <h1>14. CASOS DE USO</h1>

                        <h3>CU-01: Realizar Venta</h3>
                        <table>
                            <tr>
                                <td><strong>Actor</strong></td>
                                <td>Cajero</td>
                            </tr>
                            <tr>
                                <td><strong>Precondiciones</strong></td>
                                <td>Usuario autenticado con rol Cajero, productos con stock vigente</td>
                            </tr>
                            <tr>
                                <td><strong>Flujo principal</strong></td>
                                <td>1. Escanear producto → 2. Verificar precio y lote FEFO → 3. Agregar al carrito → 4.
                                    Repetir para más productos → 5. Seleccionar método de pago → 6. Confirmar venta → 7.
                                    Sistema descuenta stock por FEFO → 8. Genera comprobante</td>
                            </tr>
                            <tr>
                                <td><strong>Flujos alternativos</strong></td>
                                <td>3a. Producto próximo a vencer (≤7 días) → Solicitar PIN supervisor → 3b. Stock
                                    insuficiente → Mostrar error con cantidad disponible</td>
                            </tr>
                            <tr>
                                <td><strong>Postcondiciones</strong></td>
                                <td>Venta registrada con número único, stock descontado, movimiento de inventario
                                    registrado, activity_log actualizado</td>
                            </tr>
                        </table>

                        <h3>CU-02: Registrar Merma</h3>
                        <table>
                            <tr>
                                <td><strong>Actor</strong></td>
                                <td>Farmacéutico</td>
                            </tr>
                            <tr>
                                <td><strong>Precondiciones</strong></td>
                                <td>Usuario autenticado con rol Farmacéutico, producto/lote existente con stock</td>
                            </tr>
                            <tr>
                                <td><strong>Flujo principal</strong></td>
                                <td>1. Acceder a Mermas → 2. Seleccionar producto → 3. Seleccionar lote → 4. Ingresar
                                    cantidad → 5. Seleccionar motivo → 6. Ingresar descripción → 7. Ingresar PIN
                                    supervisor → 8. Confirmar → 9. Stock descontado, merma registrada, alerta generada
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Flujos alternativos</strong></td>
                                <td>7a. PIN incorrecto → Reintentar (máximo 5) → 7b. PIN bloqueado → Esperar 1 minuto
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Postcondiciones</strong></td>
                                <td>Stock descontado, waste_record creado, inventory_movement registrado, alerta creada,
                                    activity_log actualizado</td>
                            </tr>
                        </table>

                        <h3>CU-03: Recibir Compra</h3>
                        <table>
                            <tr>
                                <td><strong>Actor</strong></td>
                                <td>Almacenista</td>
                            </tr>
                            <tr>
                                <td><strong>Precondiciones</strong></td>
                                <td>Orden de compra en estado PENDIENTE, productos y lotes identificados</td>
                            </tr>
                            <tr>
                                <td><strong>Flujo principal</strong></td>
                                <td>1. Seleccionar orden pendiente → 2. Por cada item: ingresar cantidad recibida → 3.
                                    Crear/actualizar lote con número y vencimiento → 4. Crear product_batch con stock →
                                    5. Registrar movimiento tipo "compra" → 6. Actualizar estado de orden</td>
                            </tr>
                            <tr>
                                <td><strong>Postcondiciones</strong></td>
                                <td>Inventario actualizado, lotes creados, movimientos registrados, orden en estado
                                    RECIBIDA o RECIBIDA PARCIAL</td>
                            </tr>
                        </table>

                        <!-- SECCIÓN 15 -->
                        <h1>15. INSTALACIÓN</h1>

                        <h2>15.1 Prerrequisitos</h2>
                        <table>
                            <tr>
                                <th>Componente</th>
                                <th>Versión mínima</th>
                                <th>Verificación</th>
                            </tr>
                            <tr>
                                <td>PHP</td>
                                <td>8.2</td>
                                <td>php -v</td>
                            </tr>
                            <tr>
                                <td>Composer</td>
                                <td>2.x</td>
                                <td>composer --version</td>
                            </tr>
                            <tr>
                                <td>Node.js</td>
                                <td>18.x</td>
                                <td>node -v</td>
                            </tr>
                            <tr>
                                <td>NPM</td>
                                <td>9.x</td>
                                <td>npm -v</td>
                            </tr>
                            <tr>
                                <td>MySQL</td>
                                <td>8.0</td>
                                <td>mysql --version</td>
                            </tr>
                            <tr>
                                <td>Git</td>
                                <td>2.x</td>
                                <td>git --version</td>
                            </tr>
                        </table>

                        <h2>15.2 Pasos de Instalación</h2>
                        <div class="code-block"># 1. Clonar el repositorio
                            git clone https://github.com/tu-usuario/pharma-control.git
                            cd pharma-control

                            # 2. Instalar dependencias PHP
                            composer install

                            # 3. Instalar dependencias frontend
                            npm install

                            # 4. Configurar variables de entorno
                            cp .env.example .env
                            php artisan key:generate

                            # 5. Configurar conexión a base de datos en .env
                            # DB_DATABASE=pharma_control
                            # DB_USERNAME=root
                            # DB_PASSWORD=tu_password

                            # 6. Ejecutar migraciones
                            php artisan migrate

                            # 7. Ejecutar seeders (datos iniciales)
                            php artisan db:seed

                            # 8. Compilar assets frontend
                            npm run build

                            # 9. Iniciar servidor de desarrollo
                            php artisan serve

                            # 10. Configurar tareas programadas (en servidor)
                            # Agregar al crontab:
                            # * * * * * cd /ruta/al/proyecto && php artisan schedule:run >> /dev/null 2>&1</div>

                        <!-- SECCIÓN 16 -->
                        <h1>16. MANTENIMIENTO</h1>

                        <h2>16.1 Tareas Diarias (Automáticas)</h2>
                        <table>
                            <tr>
                                <th>Hora</th>
                                <th>Tarea</th>
                                <th>Comando</th>
                                <th>Responsable</th>
                            </tr>
                            <tr>
                                <td>6:00 AM</td>
                                <td>Verificar vencimientos de lotes</td>
                                <td>php artisan alertas:verificar-vencimientos</td>
                                <td>Sistema (cron)</td>
                            </tr>
                            <tr>
                                <td>6:30 AM</td>
                                <td>Verificar stock bajo</td>
                                <td>php artisan alertas:verificar-stock-bajo</td>
                                <td>Sistema (cron)</td>
                            </tr>
                            <tr>
                                <td>3:00 AM (dom)</td>
                                <td>Limpiar alertas leídas >30 días</td>
                                <td>php artisan alertas:limpiar-leidas</td>
                                <td>Sistema (cron)</td>
                            </tr>
                        </table>

                        <h2>16.2 Tareas Semanales (Manuales)</h2>
                        <ul>
                            <li>Revisar reporte de mermas de la semana</li>
                            <li>Verificar stock mínimo de productos (ajustar según demanda)</li>
                            <li>Revisar log de actividades sospechosas (activity_logs)</li>
                            <li>Verificar que los comandos programados se ejecutaron correctamente</li>
                        </ul>

                        <h2>16.3 Tareas Mensuales (Manuales)</h2>
                        <ul>
                            <li>Backup completo de base de datos (exportar .sql)</li>
                            <li>Revisar reporte de vencimientos (productos que se vencieron en el mes)</li>
                            <li>Calcular porcentaje de merma vs ventas (KPI de eficiencia)</li>
                            <li>Actualizar contraseñas de usuarios si es necesario</li>
                            <li>Verificar espacio en disco del servidor</li>
                        </ul>

                        <!-- SECCIÓN 17 -->
                        <h1>17. PLAN DE PRUEBAS</h1>

                        <h2>17.1 Pruebas Críticas (Obligatorias antes de producción)</h2>
                        <table>
                            <tr>
                                <th>#</th>
                                <th>Prueba</th>
                                <th>Escenario</th>
                                <th>Resultado Esperado</th>
                            </tr>
                            <tr>
                                <td>P01</td>
                                <td>Bloqueo de vencido</td>
                                <td>Intentar vender producto cuyo único lote vigente está vencido</td>
                                <td>Error: "Producto sin stock vigente"</td>
                            </tr>
                            <tr>
                                <td>P02</td>
                                <td>FEFO correcto</td>
                                <td>Vender producto con 2 lotes (vence jun y ago)</td>
                                <td>Se descuenta del lote que vence en junio</td>
                            </tr>
                            <tr>
                                <td>P03</td>
                                <td>Transacción atómica</td>
                                <td>Forzar error a mitad de venta con 3 items</td>
                                <td>Ningún item queda descontado parcialmente</td>
                            </tr>
                            <tr>
                                <td>P04</td>
                                <td>Race condition</td>
                                <td>2 usuarios venden mismo producto al mismo tiempo</td>
                                <td>No se vende más del stock disponible</td>
                            </tr>
                            <tr>
                                <td>P05</td>
                                <td>PIN incorrecto</td>
                                <td>Ingresar PIN incorrecto 6 veces</td>
                                <td>Bloqueo por 1 minuto después del intento 5</td>
                            </tr>
                            <tr>
                                <td>P06</td>
                                <td>Manipulación precio</td>
                                <td>Enviar precio diferente al de la BD</td>
                                <td>Error: "El precio no coincide"</td>
                            </tr>
                            <tr>
                                <td>P07</td>
                                <td>Anulación de venta</td>
                                <td>Anular venta y verificar stock</td>
                                <td>Stock se revierte completamente</td>
                            </tr>
                            <tr>
                                <td>P08</td>
                                <td>Auditoría completa</td>
                                <td>Realizar venta y verificar inventory_movements</td>
                                <td>Un registro por cada lote descontado</td>
                            </tr>
                            <tr>
                                <td>P09</td>
                                <td>Alerta de vencimiento</td>
                                <td>Ejecutar comando de verificación con lote vencido</td>
                                <td>Se genera alerta CRÍTICA</td>
                            </tr>
                            <tr>
                                <td>P10</td>
                                <td>Merma sin autorización</td>
                                <td>Intentar registrar merma sin PIN</td>
                                <td>Se requiere autorización</td>
                            </tr>
                        </table>

                        <h2>17.2 Pruebas de Rendimiento</h2>
                        <table>
                            <tr>
                                <th>Prueba</th>
                                <th>Métrica</th>
                                <th>Mínimo Aceptable</th>
                            </tr>
                            <tr>
                                <td>Búsqueda de producto</td>
                                <td>Tiempo de respuesta</td>
                                <td>&lt; 500ms</td>
                            </tr>
                            <tr>
                                <td>Procesamiento de venta (5 items)</td>
                                <td>Tiempo de respuesta</td>
                                <td>&lt; 2000ms</td>
                            </tr>
                            <tr>
                                <td>Carga del dashboard</td>
                                <td>Tiempo de respuesta</td>
                                <td>&lt; 1500ms</td>
                            </tr>
                            <tr>
                                <td>Consulta Kardex (1000 movimientos)</td>
                                <td>Tiempo de respuesta</td>
                                <td>&lt; 3000ms</td>
                            </tr>
                        </table>

                        <!-- SECCIÓN 18 -->
                        <h1>18. INTEGRACIONES FUTURAS</h1>
                        <table>
                            <tr>
                                <th>Integración</th>
                                <th>Descripción</th>
                                <th>Beneficio</th>
                                <th>Complejidad</th>
                            </tr>
                            <tr>
                                <td>Facturación Electrónica DIAN</td>
                                <td>Generación y envío de facturas electrónicas XML</td>
                                <td>Cumplimiento tributario</td>
                                <td>Alta</td>
                            </tr>
                            <tr>
                                <td>Sistema Contable</td>
                                <td>Exportación automática de ventas y compras</td>
                                <td>Automatización contable</td>
                                <td>Media</td>
                            </tr>
                            <tr>
                                <td>Aplicación Móvil</td>
                                <td>Consulta de stock y precios desde celular</td>
                                <td>Agilidad en atención</td>
                                <td>Alta</td>
                            </tr>
                            <tr>
                                <td>Alertas WhatsApp</td>
                                <td>Notificaciones de vencimiento y stock bajo</td>
                                <td>Respuesta inmediata</td>
                                <td>Baja</td>
                            </tr>
                            <tr>
                                <td>Integración Laboratorios</td>
                                <td>Catálogo y precios directos de laboratorios</td>
                                <td>Actualización automática</td>
                                <td>Alta</td>
                            </tr>
                            <tr>
                                <td>Lector de código de barras USB</td>
                                <td>Compatibilidad con escáneres de pistola</td>
                                <td>Velocidad en POS</td>
                                <td>Baja (ya soportado)</td>
                            </tr>
                            <tr>
                                <td>Impresora térmica</td>
                                <td>Impresión de tiquetes de venta</td>
                                <td>Comprobante físico</td>
                                <td>Media</td>
                            </tr>
                        </table>

                        <!-- SECCIÓN 19 -->
                        <h1>19. GLOSARIO</h1>
                        <table>
                            <tr>
                                <th>Término</th>
                                <th>Definición</th>
                            </tr>
                            <tr>
                                <td><strong>FEFO</strong></td>
                                <td>First Expired, First Out — Método de despacho que prioriza el lote con fecha de
                                    vencimiento más próxima</td>
                            </tr>
                            <tr>
                                <td><strong>FIFO</strong></td>
                                <td>First In, First Out — Método de despacho que prioriza el lote que ingresó primero
                                    (NO aplicable en farmacia)</td>
                            </tr>
                            <tr>
                                <td><strong>Lote</strong></td>
                                <td>Conjunto de unidades de un medicamento producidas en un mismo ciclo de fabricación,
                                    identificados por un número único</td>
                            </tr>
                            <tr>
                                <td><strong>Trazabilidad</strong></td>
                                <td>Capacidad de rastrear la historia de un producto desde su origen hasta su entrega al
                                    consumidor final</td>
                            </tr>
                            <tr>
                                <td><strong>Merma</strong></td>
                                <td>Pérdida de inventario por vencimiento, daño, deterioro, robo u otra causa</td>
                            </tr>
                            <tr>
                                <td><strong>Kardex</strong></td>
                                <td>Registro detallado de todas las entradas y salidas de inventario de un producto</td>
                            </tr>
                            <tr>
                                <td><strong>POS</strong></td>
                                <td>Point of Sale — Punto de Venta</td>
                            </tr>
                            <tr>
                                <td><strong>ERP</strong></td>
                                <td>Enterprise Resource Planning — Sistema de planificación de recursos empresariales
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Transacción Atómica</strong></td>
                                <td>Operación que se ejecuta completamente o no se ejecuta en absoluto, sin estados
                                    intermedios</td>
                            </tr>
                            <tr>
                                <td><strong>Race Condition</strong></td>
                                <td>Condición donde dos procesos acceden simultáneamente a los mismos datos, causando
                                    inconsistencias</td>
                            </tr>
                            <tr>
                                <td><strong>Middleware</strong></td>
                                <td>Capa intermedia que intercepta peticiones HTTP antes de que lleguen al controlador
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Rate Limiting</strong></td>
                                <td>Técnica que limita la cantidad de peticiones que un usuario puede hacer en un
                                    período</td>
                            </tr>
                            <tr>
                                <td><strong>Lock For Update</strong></td>
                                <td>Mecanismo de base de datos que bloquea filas durante una transacción para evitar
                                    modificaciones simultáneas</td>
                            </tr>
                        </table>

                        <!-- SECCIÓN 20 -->
                        <h1>20. CONCLUSIONES</h1>
                        <p>Pharma Control es una solución integral diseñada específicamente para las necesidades de las
                            farmacias y droguerías, abordando los desafíos críticos que un sistema de ventas genérico no
                            puede resolver:</p>
                        <ul>
                            <li><strong>Protección legal:</strong> El bloqueo automático de venta de medicamentos
                                vencidos protege a la farmacia de consecuencias penales.</li>
                            <li><strong>Reducción de pérdidas:</strong> La lógica FEFO minimiza las mermas por
                                vencimiento, optimizando la rotación del inventario.</li>
                            <li><strong>Trazabilidad sanitaria:</strong> El registro de batch_id en cada venta permite
                                rastrear cualquier lote hasta el cliente final.</li>
                            <li><strong>Auditoría completa:</strong> Cada movimiento de inventario queda registrado
                                permanentemente, facilitando auditorías internas y externas.</li>
                            <li><strong>Reacción proactiva:</strong> El sistema de alertas permite anticiparse a
                                problemas de vencimiento y stock bajo antes de que afecten la operación.</li>
                            <li><strong>Consistencia de datos:</strong> Las transacciones atómicas y el bloqueo de
                                registros eliminan la posibilidad de stock negativo o inconsistencias.</li>
                            <li><strong>Control de acceso:</strong> Los roles diferenciados y el PIN de supervisor
                                aseguran que cada usuario solo pueda realizar las acciones autorizadas.</li>
                        </ul>
                        <p>El sistema está arquitecturado para ser escalable y mantenible, con una clara separación de
                            responsabilidades entre controladores, servicios y modelos. Las integraciones futuras
                            (facturación electrónica, app móvil, alertas WhatsApp) pueden incorporarse sin rediseños
                            mayores gracias a esta arquitectura modular.</p>
                        <p>La implementación de Pharma Control transforma la gestión de la farmacia de un proceso manual
                            y riesgoso a un sistema automatizado, seguro y conforme a la normativa sanitaria vigente.
                        </p>

                        <br><br>
                        <p style="text-align: center; color: #9ca3af; font-size: 10px;">— Fin del documento —</p>
                        <p style="text-align: center; color: #9ca3af; font-size: 9px;">Pharma Control v2.0 — DevCol —
                            Villanueva, Bolívar — Marzo 2026</p>

                </div>
            </div>

    </main>

    <!-- Toast de notificación -->
    <div class="toast" id="toast">
        <i class="fas fa-check-circle"></i>
        <span id="toastMsg">Documento descargado correctamente</span>
    </div>

    <script>
        function descargarWord() {
            // Mostrar estado de descarga en todos los botones
            const buttons = document.querySelectorAll('.btn-download, .btn-download-large');
            buttons.forEach(btn => {
                btn.classList.add('downloading');
                btn.disabled = true;
            });

            setTimeout(() => {
                try {
                    var doc = document.getElementById("docContent");
                    var contenido = doc.innerHTML;
                    var css = "body{font-family:Arial,sans-serif;font-size:11pt}h1{font-size:18pt;color:#0f2b46;text-align:center;border-bottom:2px solid #0f2b46;padding-bottom:8px}h2{font-size:14pt;color:#0f2b46;border-bottom:1px solid #2563eb;padding-bottom:4px}h3{font-size:12pt;color:#1a4a72}h4{font-size:11pt;font-weight:bold}table{border-collapse:collapse;width:100%}th{background:#0f2b46;color:#fff;padding:6px}td{border:1px solid #ccc;padding:4px}";
                    var html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Pharma Control</title><style>' + css + '</style></head><body>' + contenido + '</body></html>';
                    var blob = new Blob([html], {type: 'application/msword'});

                    var url = URL.createObjectURL(blob);
                    var link = document.createElement("a");
                    link.href = url;
                    link.download = "Pharma_Control.doc";
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    buttons.forEach(function(btn) {
                        btn.classList.remove("downloading");
                        btn.disabled = false;
                    });

                    alert("Documento descargado correctamente!");

                } catch(e) {
                    alert("Error: " + e.message);
                    buttons.forEach(function(btn) {
                        btn.classList.remove("downloading");
                        btn.disabled = false;
                    });
                }
            }, 300);
        }
    </script>

</body>

</html>