from flask import Flask, request, jsonify
from flask_cors import CORS
import pymysql

app = Flask(__name__)
CORS(app)

# Konfigurasi Database (Sesuaikan dengan Laragon kamu)
DB_CONFIG = {
    'host': 'localhost',
    'user': 'root',
    'password': '', # Biasanya kosong di Laragon
    'database': 'ecocycle',
    'cursorclass': pymysql.cursors.DictCursor
}

# Endpoint Register
@app.route('/api/auth/register', methods=['POST'])
def register():
    data = request.json
    nama = data.get('name')
    email = data.get('email')
    password_hash = data.get('password')

    if not nama or not email or not password_hash:
        return jsonify({'message': 'Data tidak lengkap'}), 400

    try:
        conn = pymysql.connect(**DB_CONFIG)
        with conn.cursor() as cursor:
            # Cek apakah email sudah terdaftar
            cursor.execute("SELECT * FROM users WHERE email = %s", (email,))
            if cursor.fetchone():
                return jsonify({'message': 'Email sudah terdaftar'}), 400

            # Simpan user baru (password tidak di-hash dulu untuk testing)
            cursor.execute("INSERT INTO users (name, email, password_hash) VALUES (%s, %s, %s)", (nama, email, password_hash))
            conn.commit()
        return jsonify({'success': True, 'message': 'Registrasi berhasil'}), 201
    except Exception as e:
        print(e)
        return jsonify({'message': 'Terjadi kesalahan server'}), 500
    finally:
        conn.close()

# Endpoint Login
@app.route('/api/auth/login', methods=['POST'])
def login():
    data = request.json
    email = data.get('email')
    password_hash = data.get('password')

    try:
        conn = pymysql.connect(**DB_CONFIG)
        with conn.cursor() as cursor:
            cursor.execute("SELECT * FROM users WHERE email = %s AND password_hash = %s", (email, password_hash))
            user = cursor.fetchone()
            if user:
                return jsonify({'success': True, 'message': 'Login berhasil', 'data': {'token': 'dummy-token', 'user': user}}), 200
            else:
                return jsonify({'message': 'Email atau password salah'}), 401
    except Exception as e:
        print(e)
        return jsonify({'message': 'Terjadi kesalahan server'}), 500
    finally:
        conn.close()

# Endpoint untuk Update Profile
@app.route('/api/users/update', methods=['PUT'])
def update_profile():
    data = request.json
    user_id = data.get('id')
    name = data.get('name')
    email = data.get('email')

    try:
        conn = pymysql.connect(**DB_CONFIG)
        with conn.cursor() as cursor:
            cursor.execute("UPDATE users SET name = %s, email = %s WHERE id = %s", (name, email, user_id))
            conn.commit()
        return jsonify({'success': True, 'message': 'Profil berhasil diupdate'}), 200
    except Exception as e:
        print("Error Update Profile:", e)
        return jsonify({'success': False, 'message': 'Gagal update profil'}), 500
    finally:
        conn.close()

# Endpoint untuk Ubah Password
@app.route('/api/users/change-password', methods=['PUT'])
def change_password():
    data = request.json
    user_id = data.get('id')
    old_password = data.get('old_password')
    new_password = data.get('new_password')

    try:
        conn = pymysql.connect(**DB_CONFIG)
        with conn.cursor() as cursor:
            cursor.execute("SELECT * FROM users WHERE id = %s AND password_hash = %s", (user_id, old_password))
            if not cursor.fetchone():
                return jsonify({'success': False, 'message': 'Password lama salah'}), 400

            cursor.execute("UPDATE users SET password_hash = %s WHERE id = %s", (new_password, user_id))
            conn.commit()
        return jsonify({'success': True, 'message': 'Password berhasil diubah'}), 200
    except Exception as e:
        print("Error Change Password:", e)
        return jsonify({'success': False, 'message': 'Gagal mengubah password'}), 500
    finally:
        conn.close()


# Endpoint Simpan Scan
@app.route('/api/scans/save', methods=['POST'])
def save_scan():
    data = request.json
    user_id = data.get('user_id', 1)
    category = data.get('category')
    weight_kg = data.get('weight_kg')
    confidence = data.get('confidence')

    # Hitung poin (misal: 10 poin per kg)
    points_earned = int(float(weight_kg) * 10)

    try:
        conn = pymysql.connect(**DB_CONFIG)
        with conn.cursor() as cursor:
            # 1. Simpan ke tabel riwayat (pastikan tabel 'scans' ada di db)
            cursor.execute(
                "INSERT INTO waste_records (user_id, category, weight_kg, points_earned) VALUES (%s, %s, %s, %s)",
                (user_id, category, weight_kg, points_earned)
            )
            
            # 2. Tambah poin ke tabel users
            cursor.execute("UPDATE users SET points = COALESCE(points, 0) + %s WHERE id = %s", (points_earned, user_id))
            
            conn.commit()
        return jsonify({'success': True, 'message': 'Berhasil disimpan', 'points_earned': points_earned}), 201
    except Exception as e:
        print("Error Save Scan:", e)
        return jsonify({'success': False, 'message': 'Gagal menyimpan scan'}), 500
    finally:
        conn.close()


# Endpoint Riwayat / History
@app.route('/api/history', methods=['GET'])
def get_history():
    # Sementara kita ambil semua data, atau berdasarkan user_id dari query params
    user_id = request.args.get('user_id')

    try:
        conn = pymysql.connect(**DB_CONFIG)
        with conn.cursor() as cursor:
            if user_id:
                cursor.execute("SELECT * FROM waste_records WHERE user_id = %s ORDER BY created_at DESC", (user_id,))
            else:
                cursor.execute("SELECT * FROM waste_records ORDER BY created_at DESC")
            scans = cursor.fetchall()
            
        return jsonify({'success': True, 'data': {'scans': scans}}), 200
    except Exception as e:
        print("Error History:", e)
        return jsonify({'success': False, 'message': 'Gagal mengambil riwayat'}), 500
    finally:
        conn.close()

if __name__ == '__main__':
    print("Server Auth EcoCycle berjalan di http://0.0.0.0:5000")
    app.run(host='0.0.0.0', port=5000, debug=True)




