import math
import numpy as np

# ---------- Utility helpers ----------

def yes_no_enum(val):
    """
    Convert a value to 'yes', 'no', or 'unknown'.
    Treats None or NaN as 'unknown'.
    """
    if val is None or (isinstance(val, float) and math.isnan(val)):
        return "unknown"
    s = str(val).strip().lower()
    if s == "yes":
        return "yes"
    elif s == "no":
        return "no"
    return "unknown"


def yes_no_bool(val):
    """
    Convert a value to 1 (yes) or 0 (no/unknown).
    Treats None or NaN as 0.
    """
    if val is None or (isinstance(val, float) and math.isnan(val)):
        return 0
    return 1 if str(val).strip().lower() == "yes" else 0


def safe_value(val, default=None):
    """
    Safely convert Excel values to JSON-serializable Python types.
    Returns the default value for None or NaN.
    """
    if val is None or (isinstance(val, float) and np.isnan(val)):
        return default
    if isinstance(val, (np.integer, np.int64, np.int32)):
        return int(val)
    if isinstance(val, (np.floating, np.float64, np.float32)):
        return float(val)
    return val
