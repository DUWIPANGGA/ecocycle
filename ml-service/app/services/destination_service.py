from __future__ import annotations

from dataclasses import dataclass, field

from app.schemas.waste import ClassificationPrediction


def _clamp(value: float, low: float = 0.0, high: float = 1.0) -> float:
    return max(low, min(high, value))


def _triangle(x: float, a: float, b: float, c: float) -> float:
    if x <= a or x >= c:
        return 0.0
    if x == b:
        return 1.0
    if x < b:
        return (x - a) / (b - a) if b > a else 1.0
    return (c - x) / (c - b) if c > b else 1.0


def _trapezoid(x: float, a: float, b: float, c: float, d: float) -> float:
    if x <= a or x >= d:
        return 0.0
    if b <= x <= c:
        return 1.0
    if x < b:
        return (x - a) / (b - a) if b > a else 1.0
    return (d - x) / (d - c) if d > c else 1.0


@dataclass
class DestinationDecision:
    destination: str
    label: str
    recommendation_type: str
    title: str
    description: str
    steps: list[str]
    safety_warning: list[str]
    alternatives: list[str]
    is_suitable: bool
    fuzzy: dict[str, object] | None = None


DESTINATIONS: dict[str, dict[str, object]] = {
    "pakan_maggot": {
        "label": "Pakan Magot (BSF)",
        "recommendation_type": "animal_feed",
        "title": "Cocok Dijadikan Pakan Magot (BSF)",
        "description": (
            "Sampah organik ini memiliki kadar air dan kesegaran yang mendukung "
            "untuk difermentasi sebagai pakan larva Black Soldier Fly (magot)."
        ),
        "steps": [
            "Pilah sampah organik dari plastik, logam, dan bahan kimia.",
            "Cacah menjadi bagian kecil agar lebih mudah dicerna magot.",
            "Fermentasikan 1-2 hari untuk mengurangi bau dan patogen.",
            "Berikan ke biopond magot dalam porsi bertahap.",
            "Jaga kelembapan media dan panen magot secara berkala.",
        ],
        "safety_warning": [
            "Jangan berikan sampah yang berjamur parah, berbau busuk menyengat, atau bercampur bahan kimia.",
            "Hindari sisa lauk hewani dalam jumlah besar.",
        ],
        "alternatives": ["kompos"],
        "is_suitable": True,
    },
    "kompos": {
        "label": "Kompos",
        "recommendation_type": "fertilizer",
        "title": "Cocok Dijadikan Kompos",
        "description": (
            "Sampah organik ini lebih sesuai diolah menjadi kompos karena "
            "cenderung lebih kering/berserat dan aman untuk difermentasi."
        ),
        "steps": [
            "Pilah dari bahan anorganik dan bahan kimia.",
            "Cacah bahan menjadi bagian lebih kecil.",
            "Campurkan bahan hijau dan cokelat dengan perbandingan seimbang.",
            "Aduk berkala dan jaga kelembapan tumpukan kompos.",
            "Panen kompos setelah matang (warna gelap dan berbau tanah).",
        ],
        "safety_warning": [
            "Hindari sampah yang berjamur parah atau bercampur bahan kimia."
        ],
        "alternatives": ["pakan_maggot", "other"],
        "is_suitable": True,
    },
    "daur_ulang": {
        "label": "Bank Sampah / Daur Ulang",
        "recommendation_type": "recycling",
        "title": "Daur Ulang ke Bank Sampah",
        "description": (
            "Sampah ini tergolong anorganik dan dapat didaur ulang menjadi "
            "bahan baku atau produk baru."
        ),
        "steps": [
            "Bersihkan dan keringkan material.",
            "Pilah berdasarkan jenis material (plastik, kertas, logam, kaca).",
            "Pipihkan bila aman untuk menghemat ruang.",
            "Setorkan ke bank sampah atau pengepul terdekat.",
            "Ikuti panduan setempat untuk material khusus.",
        ],
        "safety_warning": [
            "Hati-hati dengan material tajam seperti kaca atau kaleng."
        ],
        "alternatives": ["other"],
        "is_suitable": True,
    },
    "penanganan_khusus": {
        "label": "Penanganan Khusus (B3)",
        "recommendation_type": "not_suitable",
        "title": "Perlu Penanganan Khusus B3",
        "description": (
            "Sampah ini tergolong berbahaya (B3) dan tidak boleh dicampur "
            "dengan sampah biasa atau diolah menjadi kompos/pakan."
        ),
        "steps": [
            "Jangan mencampur dengan sampah organik atau daur ulang.",
            "Simpan di wadah tertutup dan terpisah.",
            "Serahkan ke fasilitas pengelolaan B3 atau drop point resmi.",
            "Ikuti petunjuk penanganan pada kemasan bila ada.",
        ],
        "safety_warning": [
            "Jauhkan dari jangkauan anak dan sumber panas.",
            "Jangan membakar atau membuang ke saluran air.",
        ],
        "alternatives": [],
        "is_suitable": False,
    },
    "tidak_disarankan": {
        "label": "Tidak Disarankan untuk Diolah",
        "recommendation_type": "not_suitable",
        "title": "Residu — Tidak Disarankan Diolah",
        "description": (
            "Sampah ini tergolong non-daur ulang. Sebaiknya kurangi "
            "penggunaannya dan buang sesuai prosedur residu."
        ),
        "steps": [
            "Pastikan sampah sudah dipilah dari organik dan material daur ulang.",
            "Kurangi penggunaan barang sekali pakai sejenis.",
            "Buang ke tempat sampah residu sesuai aturan setempat.",
        ],
        "safety_warning": [],
        "alternatives": [],
        "is_suitable": False,
    },
}

DESTINATION_BY_CLASS = {
    "Recyclable": "daur_ulang",
    "Hazardous": "penanganan_khusus",
    "Non-Recyclable": "tidak_disarankan",
}

MAGGOT_THRESHOLD = 0.55


class DestinationService:
    """Rule-based + fuzzy advisor deciding where waste should go.

    Organic waste is routed between maggot feed (BSF) and compost using a
    small Mamdani-style fuzzy system. Other classes use deterministic rules.
    """

    def decide(self, prediction: ClassificationPrediction) -> DestinationDecision:
        predicted_class = prediction.predicted_class
        if predicted_class == "Organic":
            return self._decide_organic(prediction)

        destination = DESTINATION_BY_CLASS.get(predicted_class or "", "tidak_disarankan")
        return self._build(destination, fuzzy=None)

    def _decide_organic(self, prediction: ClassificationPrediction) -> DestinationDecision:
        probabilities = prediction.class_probabilities or {}
        organic = _clamp(float(probabilities.get("Organic", prediction.confidence or 0.0)))
        others = [
            value for name, value in probabilities.items() if name != "Organic"
        ]
        margin = _clamp(organic - max(others) if others else organic)
        moisture = _clamp(float(prediction.image_features.get("moisture_proxy", 0.5)))

        memberships = {
            "organic_high": _trapezoid(organic, 0.55, 0.70, 1.0, 1.0),
            "organic_mid": _triangle(organic, 0.40, 0.55, 0.75),
            "organic_low": _trapezoid(organic, 0.0, 0.0, 0.38, 0.52),
            "moisture_wet": _trapezoid(moisture, 0.55, 0.68, 1.0, 1.0),
            "moisture_mid": _triangle(moisture, 0.35, 0.52, 0.70),
            "moisture_dry": _trapezoid(moisture, 0.0, 0.0, 0.38, 0.52),
            "certainty_high": _trapezoid(margin, 0.20, 0.32, 1.0, 1.0),
            "certainty_low": _trapezoid(margin, 0.0, 0.0, 0.14, 0.26),
        }

        rules = [
            (
                "R1",
                "Organik tinggi + lembap + yakin -> pakan magot tinggi",
                min(
                    memberships["organic_high"],
                    memberships["moisture_wet"],
                    memberships["certainty_high"],
                ),
                0.92,
            ),
            (
                "R2",
                "Organik tinggi + kelembapan sedang + yakin -> pakan magot sedang",
                min(
                    memberships["organic_high"],
                    memberships["moisture_mid"],
                    memberships["certainty_high"],
                ),
                0.68,
            ),
            (
                "R3",
                "Organik tinggi + kering -> condong kompos",
                min(memberships["organic_high"], memberships["moisture_dry"]),
                0.20,
            ),
            (
                "R4",
                "Organik sedang -> pakan magot sedang",
                memberships["organic_mid"],
                0.50,
            ),
            (
                "R5",
                "Keyakinan rendah -> condong kompos (lebih aman)",
                memberships["certainty_low"],
                0.30,
            ),
            (
                "R6",
                "Organik rendah -> kompos",
                memberships["organic_low"],
                0.08,
            ),
        ]

        fired = [
            {
                "id": rule_id,
                "description": description,
                "strength": round(strength, 4),
                "consequent": consequent,
            }
            for rule_id, description, strength, consequent in rules
            if strength > 0
        ]

        weighted_sum = sum(rule[2] * rule[3] for rule in rules)
        strength_sum = sum(rule[2] for rule in rules)
        maggot_fitness = weighted_sum / strength_sum if strength_sum > 0 else 0.5

        destination = "pakan_maggot" if maggot_fitness >= MAGGOT_THRESHOLD else "kompos"

        fuzzy = {
            "applied": True,
            "inputs": {
                "organic_probability": round(organic, 4),
                "certainty_margin": round(margin, 4),
                "moisture_proxy": round(moisture, 4),
            },
            "memberships": {key: round(value, 4) for key, value in memberships.items()},
            "rules": fired,
            "maggot_fitness": round(maggot_fitness, 4),
            "threshold": MAGGOT_THRESHOLD,
            "decision": destination,
        }

        return self._build(destination, fuzzy=fuzzy)

    @staticmethod
    def _build(destination: str, fuzzy: dict[str, object] | None) -> DestinationDecision:
        definition = DESTINATIONS[destination]
        return DestinationDecision(
            destination=destination,
            label=str(definition["label"]),
            recommendation_type=str(definition["recommendation_type"]),
            title=str(definition["title"]),
            description=str(definition["description"]),
            steps=[str(step) for step in definition["steps"]],  # type: ignore[union-attr]
            safety_warning=[str(item) for item in definition["safety_warning"]],  # type: ignore[union-attr]
            alternatives=[str(item) for item in definition["alternatives"]],  # type: ignore[union-attr]
            is_suitable=bool(definition["is_suitable"]),
            fuzzy=fuzzy,
        )
