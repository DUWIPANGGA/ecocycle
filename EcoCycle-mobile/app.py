from flask import Flask, request, jsonify
from flask_cors import CORS
from werkzeug.security import generate_password_hash, check_password_hash
import pymysql

app = Flask(__name__)
CORS(app)

def get_db():
    return pymysql.connect(
        host='localhost',
        user='root',
        password='',
        database='ecocycle',
        cursorclass=pymysql.cursors.DictCursor
    )

@app.route('/api/auth/register', methods=['POST'])
def register():
    data = request.json
    name = data.get('name')
    email = data.get('email')
    password = data.get('password')

    if not name or not email or not password:
        return jsonify({"success": False, "message": "Data tidak lengkap"}), 400

    hashed_password = generate_password_hash(password)
    try:
        db = get_db()
        with db.cursor() as cursor:
            cursor.execute("SELECT * FROM users WHERE email=%s", (email,))
            if cursor.fetchone():
                return jsonify({"success": False, "message": "Email sudah terdaftar"}), 409

            cursor.execute(
                "INSERT INTO users (name, email, password_hash) VALUES (%s, %s, %s)",
                (name, email, hashed_password)
            )
            db.commit()
        return jsonify({"success": True, "message": "Registrasi berhasil"}), 201
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500
    finally:
        db.close()

@app.route('/api/auth/login', methods=['POST'])
def login():
    data = request.json
    email = data.get('email')
    password = data.get('password')

    try:
        db = get_db()
        with db.cursor() as cursor:
            cursor.execute("SELECT * FROM users WHERE email=%s", (email,))
            user = cursor.fetchone()

            if user and check_password_hash(user['password_hash'], password):
                return jsonify({
                    "success": True,
                    "message": "Login berhasil",
                    "data": {
                        "token": "dummy-token-123",
                        "user": {
                            "id": user['id'],
                            "name": user['name'],
                            "email": user['email']
                        }
                    }
                }), 200
            else:
                return jsonify({"success": False, "message": "Email atau password salah"}), 401
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500
    finally:
        db.close()

@app.route('/api/users/update', methods=['PUT'])
def update_user():
    data = request.json
    user_id = data.get('user_id')
    new_name = data.get('name')
    new_email = data.get('email')

    if not user_id or not new_name or not new_email:
        return jsonify({"success": False, "message": "Data tidak lengkap"}), 400

    try:
        db = get_db()
        with db.cursor() as cursor:
            cursor.execute(
                "UPDATE users SET name=%s, email=%s WHERE id=%s",
                (new_name, new_email, user_id)
            )
            db.commit()
        return jsonify({"success": True, "message": "Profil berhasil diperbarui"}), 200
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500
    finally:
        db.close()

@app.route('/api/scans/save', methods=['POST'])
def save_scan():
    data = request.json
    user_id = data.get('user_id', 1)
    category = data.get('category')
    weight_kg = data.get('weight_kg')
    confidence = data.get('confidence', 0.0)
    points = int(float(weight_kg) * 20)

    if not category or weight_kg is None:
        return jsonify({"success": False, "message": "Data tidak lengkap"}), 400

    try:
        db = get_db()
        with db.cursor() as cursor:
            cursor.execute(
                "INSERT INTO waste_records (user_id, category, weight_kg, confidence, points_earned) VALUES (%s, %s, %s, %s, %s)",
                (user_id, category, weight_kg, confidence, points)
            )
            db.commit()
        return jsonify({"success": True, "message": "Data berhasil disimpan", "points_earned": points}), 201
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500
    finally:
        db.close()

@app.route('/api/history', methods=['GET'])
def get_history():
    user_id = 1

    try:
        db = get_db()
        with db.cursor() as cursor:
            cursor.execute(
                "SELECT id, category, weight_kg, points_earned, created_at FROM waste_records WHERE user_id=%s ORDER BY created_at DESC",
                (user_id,)
            )
            scans = cursor.fetchall()

            cursor.execute(
                "SELECT id, product_name, points_spent, created_at FROM transactions WHERE user_id=%s ORDER BY created_at DESC",
                (user_id,)
            )
            transactions = cursor.fetchall()

        return jsonify({
            "success": True,
            "data": {"scans": scans, "transactions": transactions}
        }), 200
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500
    finally:
        db.close()

@app.route('/api/rewards/redeem', methods=['POST'])
def redeem_reward():
    data = request.json
    user_id = data.get('user_id', 1)
    product_name = data.get('product_name')
    points_spent = data.get('points_spent')

    if not product_name or points_spent is None:
        return jsonify({"success": False, "message": "Data tidak lengkap"}), 400

    try:
        db = get_db()
        with db.cursor() as cursor:
            cursor.execute("SELECT SUM(points_earned) as total_points FROM waste_records WHERE user_id=%s", (user_id,))
            result = cursor.fetchone()
            total_points = result['total_points'] or 0

            if total_points < points_spent:
                return jsonify({"success": False, "message": "Poin tidak cukup"}), 400

            cursor.execute(
                "INSERT INTO transactions (user_id, product_name, points_spent) VALUES (%s, %s, %s)",
                (user_id, product_name, points_spent)
            )
            db.commit()
        return jsonify({"success": True, "message": "Penukaran berhasil"}), 201
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500
    finally:
        db.close()

@app.route('/api/rewards/redeem', methods=['POST'])
def redeem_reward():
    data = request.json
    user_id = data.get('user_id', 1)
    product_name = data.get('product_name')
    points_spent = data.get('points_spent')

    if not product_name or points_spent is None:
        return jsonify({"success": False, "message": "Data tidak lengkap"}), 400

    try:
        db = get_db()
        with db.cursor() as cursor:
            cursor.execute("SELECT SUM(points_earned) as total_points FROM waste_records WHERE user_id=%s", (user_id,))
            result = cursor.fetchone()
            total_points = result['total_points'] or 0

            if total_points < points_spent:
                return jsonify({"success": False, "message": "Poin tidak cukup"}), 400

            cursor.execute(
                "INSERT INTO transactions (user_id, product_name, points_spent) VALUES (%s, %s, %s)",
                (user_id, product_name, points_spent)
            )
            db.commit()
        return jsonify({"success": True, "message": "Penukaran berhasil"}), 201
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500
    finally:
        db.close()

if __name__ == '__main__':
    app.run(host='0.0.0.0', port=5000, debug=True)

@app.route('/api/users/update', methods=['PUT'])
def update_user():
    data = request.json
    user_id = data.get('user_id')
    new_name = data.get('name')
    new_email = data.get('email')

    if not user_id or not new_name or not new_email:
        return jsonify({"success": False, "message": "Data tidak lengkap"}), 400

    try:
        db = get_db()
        with db.cursor() as cursor:
            cursor.execute(
                "UPDATE users SET name=%s, email=%s WHERE id=%s",
                (new_name, new_email, user_id)
            )
            db.commit()
        return jsonify({"success": True, "message": "Profil berhasil diperbarui"}), 200
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500
    finally:
        db.close()

@app.route('/api/users/change-password', methods=['PUT'])
def change_password():
    data = request.json
    user_id = data.get('user_id')
    old_password = data.get('old_password')
    new_password = data.get('new_password')

    if not user_id or not old_password or not new_password:
        return jsonify({"success": False, "message": "Data tidak lengkap"}), 400

    try:
        db = get_db()
        with db.cursor() as cursor:
            cursor.execute("SELECT password_hash FROM users WHERE id=%s", (user_id,))
            user = cursor.fetchone()

            if not user or not check_password_hash(user['password_hash'], old_password):
                return jsonify({"success": False, "message": "Password lama salah"}), 401

            new_hash = generate_password_hash(new_password)
            cursor.execute("UPDATE users SET password_hash=%s WHERE id=%s", (new_hash, user_id))
            db.commit()
        return jsonify({"success": True, "message": "Password berhasil diubah"}), 200
    except Exception as e:
        return jsonify({"success": False, "message": str(e)}), 500
    finally:
        db.close()
