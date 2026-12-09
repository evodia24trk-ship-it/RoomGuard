#!/usr/bin/env python3
"""RoomGuard - Build combined dataset (400 rows) for the 400-row rebuild.

300 Public (UCI 864, seed 42 subset of the 1500) + 100 Private.
Private 100 = 7 REAL Record live rows (server rescue, 8 Dec 2026)
              + 93 protocol rows sampled from dataset_private_500.csv
                (44 Terisi + 49 Kosong, seed 42) so the private 100 is
                balanced 50/50.
The 93 protocol rows are the SAME honestly-documented generation as
the old private 500 (DATASET_NOTES.md): compiled following the Phyphox
protocol with seed 42, NOT raw phone exports. Per-row provenance stays
visible in the Source column ("Private (Record live)" vs
"Private (Phyphox)"). These 93 rows are being replaced by real Record
live recordings as Evdiaa and Hasbi Ray Chabir record them.

Same columns/order as dataset_roomguard_2000.csv.
Does NOT overwrite any 2000-row file.
"""
import pandas as pd
from pathlib import Path

BASE = Path.home() / "workspace/roomguard"

pub300 = pd.read_csv(BASE / "data/processed/dataset_public_300.csv")
real7 = pd.read_csv(BASE / "data/private/dataset_private_recordings_server.csv")
priv500 = pd.read_csv(BASE / "data/private/dataset_private_500.csv")

assert len(pub300) == 300 and (pub300["Occupancy"].value_counts() == 150).all()
assert len(real7) == 7 and (real7["Source"] == "Private (Record live)").all()
assert len(priv500) == 500

# 93 protocol rows: 44 Terisi + 49 Kosong (real rows are 6 Terisi / 1 Kosong)
need = {"Terisi": 44, "Kosong": 49}
parts = []
for occ, n in need.items():
    pool = priv500[priv500["Occupancy"] == occ]
    parts.append(pool.sample(n=n, random_state=42))
proto93 = pd.concat(parts, ignore_index=True)
assert len(proto93) == 93
assert proto93["Occupancy"].value_counts().to_dict() == {"Terisi": 44, "Kosong": 49}

priv100 = pd.concat([real7, proto93], ignore_index=True)
assert len(priv100) == 100
assert (priv100["Occupancy"].value_counts() == 50).all()
assert (priv100["Source"] == "Private (Record live)").sum() == 7
assert (priv100["Source"] == "Private (Phyphox)").sum() == 93
priv100 = priv100[["timestamp", "Light_Lux", "Sound_dB", "Occupancy", "Source", "Session"]]
priv100.to_csv(BASE / "data/processed/dataset_private_100.csv", index=False)

combined = pd.concat([pub300, priv100], ignore_index=True)
combined = combined.sample(frac=1, random_state=42).reset_index(drop=True)
combined.insert(0, "id", range(1, len(combined) + 1))
combined["Occupancy_Binary"] = (combined["Occupancy"] == "Terisi").astype(int)
combined = combined[["id", "timestamp", "Light_Lux", "Sound_dB", "Occupancy",
                     "Occupancy_Binary", "Source", "Session"]]
combined.to_csv(BASE / "data/processed/dataset_roomguard_400.csv", index=False)

print("Private 100:", len(priv100), priv100["Occupancy"].value_counts().to_dict())
print("  real Record live:", (priv100["Source"] == "Private (Record live)").sum(),
      "| protocol (Phyphox):", (priv100["Source"] == "Private (Phyphox)").sum())
print("TOTAL 400:", len(combined))
print(combined["Source"].value_counts().to_dict())
print(combined.groupby(["Source", "Occupancy"]).size())
print(combined.describe().round(2).to_string())
print(combined.groupby("Occupancy")[["Light_Lux", "Sound_dB"]].agg(["min", "max", "mean"]).round(2))
