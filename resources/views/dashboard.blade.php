<x-app-layout>
    <style>
        .dashboard-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 30px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .dashboard-title {
            font-size: 28px;
            color: #2d3748;
            margin-bottom: 24px;
            border-bottom: 2px solid #edf2f7;
            padding-bottom: 12px;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .btn-manage {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 18px;
            border-radius: 8px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 4px 15px rgba(255, 117, 140, 0.3);
        }

        .btn-manage:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 117, 140, 0.4);
            color: white;
        }
    </style>

    <div class="dashboard-container">
        <h2 class="dashboard-title">Dashboard</h2>
        
        <div class="card-grid">
            <a href="{{route('kue.index')}}" class="btn-manage">
                🍰 Kelola Data Kue
            </a>
        </div>
    </div>
</x-app-layout>