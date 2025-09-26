import React, { useState } from "react";
import { toggleStaffStatus } from "../../../api/GatekeeperDashboard/staff";
import '../../StaffHub/staff-hub.css';

const ToggleStaffStatus = ({ staffId, isActive, isSelf, onToggled }) => {
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);

    const handleToggle = async () => {
        if (isActive) {
            const ok = window.confirm(isSelf
                ? "You cannot deactivate your own account."
                : "Deactivate this staff member? They will lose access until reactivated.");
            if (!ok || isSelf) return;
        } else {
            // Reactivation, proceed without confirm
        }
        setLoading(true);
        setError(null);
        try {
            await toggleStaffStatus(staffId);
            onToggled?.(); // Refresh parent list
        } catch (err) {
            const apiMsg = err?.response?.data?.message;
            setError(apiMsg || err.message || "Failed to update staff status.");
        } finally {
            setLoading(false);
        }
    };

    return (
        <div style={{display:'flex', flexDirection:'column', alignItems:'flex-start'}}>
            <div style={{display:'flex', alignItems:'center', gap:8}}>
                <button
                    onClick={handleToggle}
                    disabled={loading || isSelf}
                    className="sh-btn sh-btn--primary"
                    title={isSelf ? 'Self account cannot be deactivated' : undefined}
                >
                    {loading
                        ? isActive
                            ? "Deactivating..."
                            : "Reactivating..."
                        : isActive
                            ? "Deactivate"
                            : "Reactivate"}
                </button>
                {isSelf && (
                    <span
                        className="sh-card__meta"
                        style={{fontSize:12, color:'#6b7280', whiteSpace:'nowrap'}}
                    >
                        Self account cannot be deactivated.
                    </span>
                )}
            </div>
            {error && <p className="sh-error" style={{fontSize:12, marginTop:4}}>{error}</p>}
        </div>
    );
};

export default ToggleStaffStatus;
