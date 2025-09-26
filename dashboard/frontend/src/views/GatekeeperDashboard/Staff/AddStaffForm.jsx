import React, { useState } from "react";
import { addTrustedStaff } from "../../../api/GatekeeperDashboard/staff";
import '../../StaffHub/staff-hub.css';

const AddStaffForm = ({ onAdded }) => {
    const [userId, setUserId] = useState("");
    const [loading, setLoading] = useState(false);
    const [message, setMessage] = useState(null);
    const [error, setError] = useState(null);

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setError(null);
        setMessage(null);

        try {
            await addTrustedStaff(userId);
            setMessage("Staff member added successfully.");
            setUserId("");
            onAdded?.(); // Optional refresh callback
        } catch (err) {
            setError(
                err.response?.data?.detail || "Failed to add staff member."
            );
        } finally {
            setLoading(false);
        }
    };

    return (
        <div className="sh-card" style={{marginTop:16}}>
            <h3 className="sh-card__title" style={{fontSize:16}}>Add Trusted Staff</h3>
            <form onSubmit={handleSubmit} style={{display:'flex', gap:12, alignItems:'center'}}>
                <input
                    type="number"
                    placeholder="User ID"
                    value={userId}
                    onChange={(e) => setUserId(e.target.value)}
                    className="sh-input"
                    required
                    style={{width:120}}
                />
                <button type="submit" className="sh-btn sh-btn--primary" disabled={loading}>
                    {loading ? "Adding..." : "Add"}
                </button>
            </form>

            {message && <p className="sh-card__meta" style={{color:'#065f46', marginTop:8}}>{message}</p>}
            {error && <p className="sh-error" style={{marginTop:8}}>{error}</p>}
        </div>
    );
};

export default AddStaffForm;
