#!/usr/bin/env python3
"""Subset publik 300 baris untuk dataset RoomGuard 400 (300 publik + 100 private).

Diambil dari dataset_public_1500.csv yang sudah ada (sumber UCI 864,
link dataset tetap sama) — stratified 150 Terisi + 150 Kosong,
random_state=42, sama seperti metode build_dataset.py.
Private 100 baris TIDAK dibuat di sini: itu harus rekaman Record live
asli (7 baris sudah ada di server per 8 Des 2026; sisanya masih harus
direkam Evdiaa/Hasbi Ray Chabir).
"""
import pandas as pd

BASE = "/home/hatch/workspace/roomguard"
pub = pd.read_csv(BASE + "/data/processed/dataset_public_1500.csv")
sub = pd.concat([g.sample(n=150, random_state=42) for _, g in pub.groupby("Occupancy")])
sub = sub.sample(frac=1, random_state=42).reset_index(drop=True)
assert len(sub) == 300
assert (sub["Occupancy"].value_counts() == 150).all()
assert (sub["Source"] == "Public (UCI 864)").all()
sub.to_csv(BASE + "/data/processed/dataset_public_300.csv", index=False)
print("wrote dataset_public_300.csv:", len(sub), "rows,",
      dict(sub["Occupancy"].value_counts()))
