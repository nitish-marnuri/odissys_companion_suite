import React, { useState } from "react";
import { editTrustedStaff } from "../../../api/GatekeeperDashboard/staff";
import '../../StaffHub/staff-hub.css';

const EditStaffForm = ({ staff, onUpdated }) => {
    const [formData, setFormData] = useState({
        first_name: staff.user.first_name,
        last_name: staff.user.last_name,
        email: staff.user.email,
    });

    const [loading, setLoading] = useState(false);
    const [message, setMessage] = useState(null);
    const [error, setError] = useState(null);

    const handleChange = (e) => {
        setFormData((prev) => ({
            ...prev,
            [e.target.name]: e.target.value,
        }));
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setLoading(true);
        setMessage(null);
        setError(null);

        try {
            await editTrustedStaff(staff.id, formData);
            setMessage("Staff details updated.");
            onUpdated?.(); // Refresh parent
        } catch (err) {
            setError(err.message || "Failed to update staff member.");
        } finally {
            setLoading(false);
        }
    };

    return (
        <form onSubmit={handleSubmit} style={{display:'grid', gap:12, background:'#f9fafb', padding:16, borderRadius:8, marginTop:16}}>
            <div>
                <div className="sh-field__label">First Name</div>
                <input
                    name="first_name"
                    value={formData.first_name}
                    onChange={handleChange}
                    className="sh-input"
                    style={{width:'100%'}}
                />
            </div>
            <div>
                <div className="sh-field__label">Last Name</div>
                <input
                    name="last_name"
                    value={formData.last_name}
                    onChange={handleChange}
                    className="sh-input"
                    style={{width:'100%'}}
                />
            </div>
            <div>
                <div className="sh-field__label">Email</div>
                <input
                    type="email"
                    name="email"
                    value={formData.email}
                    onChange={handleChange}
                    className="sh-input"
                    style={{width:'100%'}}
                />
            </div>
            <button type="submit" className="sh-btn sh-btn--primary" disabled={loading}>
                {loading ? "Saving..." : "Save Changes"}
            </button>
            {message && <p className="sh-card__meta" style={{color:'#065f46'}}>{message}</p>}
            {error && <p className="sh-error">{error}</p>}
        </form>
    );
};

export default EditStaffForm;
