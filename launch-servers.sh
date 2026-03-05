#!/bin/bash

# Laravel Multi-Tenant News Themes - Server Launcher
# Script untuk jalankan semua tema sekaligus

echo "🚀 Laravel Multi-Tenant News Themes - Server Launcher"
echo "=================================================="
echo ""

# Fungsi untuk jalankan server di background
launch_server() {
    local port=$1
    local name=$2
    
    echo "🌐 Menjalankan $name di port $port..."
    
    # Jalankan server di background
    php artisan serve --port=$port > /dev/null 2>&1 &
    
    # Simpan PID untuk referensi
    echo $! > "server_$port.pid"
    
    echo "✅ $name berjalan di http://localhost:$port"
}

# Fungsi untuk hentikan semua server
stop_servers() {
    echo "🛑 Menghentikan semua server..."
    
    # Hentikan semua server PHP
    pkill -f "php artisan serve" 2>/dev/null
    
    # Hapus file PID
    rm -f server_*.pid 2>/dev/null
    
    echo "✅ Semua server dihentikan"
}

# Menu utama
show_menu() {
    echo ""
    echo "PILIH OPSI:"
    echo "1. Jalankan semua tema (5 server)"
    echo "2. Jalankan satu tema saja"
    echo "3. Hentikan semua server"
    echo "4. Status server"
    echo "5. Keluar"
    echo ""
    read -p "Pilih opsi (1-5): " choice
    
    case $choice in
        1)
            echo ""
            echo "🎯 Menjalankan semua tema..."
            launch_server 8001 "Portal Utama"
            launch_server 8002 "Sport Mania"
            launch_server 8003 "Tech Daily"
            launch_server 8004 "Lifestyle Buzz"
            launch_server 8005 "Politics Paper"
            echo ""
            echo "🎉 Semua server berjalan!"
            echo "📖 Lihat TESTING_GUIDE.md untuk info lengkap"
            ;;
        2)
            echo ""
            echo "PILIH TEMA:"
            echo "1. Portal Utama (port 8001)"
            echo "2. Sport Mania (port 8002)"
            echo "3. Tech Daily (port 8003)"
            echo "4. Lifestyle Buzz (port 8004)"
            echo "5. Politics Paper (port 8005)"
            echo ""
            read -p "Pilih tema (1-5): " theme_choice
            
            case $theme_choice in
                1) launch_server 8001 "Portal Utama" ;;
                2) launch_server 8002 "Sport Mania" ;;
                3) launch_server 8003 "Tech Daily" ;;
                4) launch_server 8004 "Lifestyle Buzz" ;;
                5) launch_server 8005 "Politics Paper" ;;
                *) echo "❌ Pilihan tidak valid" ;;
            esac
            ;;
        3)
            stop_servers
            ;;
        4)
            echo ""
            echo "📊 STATUS SERVER:"
            echo "=================="
            
            for port in 8001 8002 8003 8004 8005; do
                if curl -s "http://localhost:$port" > /dev/null; then
                    echo "✅ localhost:$port - AKTIF"
                else
                    echo "❌ localhost:$port - TIDAK AKTIF"
                fi
            done
            ;;
        5)
            echo "👋 Keluar..."
            exit 0
            ;;
        *)
            echo "❌ Pilihan tidak valid"
            ;;
    esac
}

# Cek jika Laravel terinstall
if ! command -v php &> /dev/null; then
    echo "❌ PHP tidak terinstall"
    exit 1
fi

# Cek jika artisan tersedia
if [ ! -f "artisan" ]; then
    echo "❌ File artisan tidak ditemukan. Pastikan kamu di root folder Laravel."
    exit 1
fi

# Loop menu
while true; do
    show_menu
done