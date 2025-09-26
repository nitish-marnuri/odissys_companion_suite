import React, { useEffect, useState } from "react";
import { getFullUserInfo } from '../../../api/Services/authService';
import { getStaffList } from "../../../api/GatekeeperDashboard/staff";
import ToggleStaffStatus from "./ToggleStaffStatus";
import EditStaffForm from "./EditStaffForm";
import '../../StaffHub/staff-hub.css';

const StaffList = () => {
    const [selectedStaff, setSelectedStaff] = useState(null);
    const [staffList, setStaffList] = useState([]);
    const [loading, setLoading] = useState(true);
    const [me, setMe] = useState(null);
    const [error, setError] = useState(null);

    const refreshData = async () => {
        setLoading(true);
        setError(null);
        try {
            const [meResp, staffResp] = await Promise.all([
                getFullUserInfo(),
                getStaffList(),
            ]);
            setMe(meResp);
            setStaffList(staffResp.data);
        } catch (err) {
            setError(err.message || "Failed to load staff list.");
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
    refreshData();
    }, []);

        if (loading) return <div className="sh-card"><div className="sh-card__meta">Loading staff members…</div></div>;
        if (error) return <div className="sh-card"><div className="sh-error">{error}</div></div>;

    return (
                <div className="sh-card">
                        <h2 className="sh-card__title">Trusted Staff Members</h2>

            {staffList.length === 0 ? (
                                <p className="sh-empty">No staff members found.</p>
            ) : (
                <>
                                        <div style={{overflowX:'auto', marginTop: 12}}>
                                            <table style={{width:'100%', borderCollapse:'collapse', fontSize:14}}>
                                                <thead>
                                                    <tr style={{background:'#f3f4f6', textAlign:'left'}}>
                                                        <th style={{padding:8, border:'1px solid #e5e7eb'}}>Name</th>
                                                        <th style={{padding:8, border:'1px solid #e5e7eb'}}>Email</th>
                                                        <th style={{padding:8, border:'1px solid #e5e7eb'}}>Status</th>
                                                        <th style={{padding:8, border:'1px solid #e5e7eb'}}>Assigned</th>
                                                        <th style={{padding:8, border:'1px solid #e5e7eb'}}>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {staffList.map((staff) => (
                                                        <tr key={staff.id}>
                                                            <td style={{padding:8, border:'1px solid #e5e7eb'}}>
                                                                {staff.user.first_name} {staff.user.last_name}
                                                            </td>
                                                            <td style={{padding:8, border:'1px solid #e5e7eb'}}>{staff.user.email}</td>
                                                            <td style={{padding:8, border:'1px solid #e5e7eb'}}>
                                                                <span className={`sh-badge ${staff.is_active ? 'sh-badge--green' : 'sh-badge--amber'}`}>
                                                                    {staff.is_active ? 'Active' : 'Inactive'}
                                                                </span>
                                                            </td>
                                                            <td style={{padding:8, border:'1px solid #e5e7eb'}}>
                                                                {new Date(staff.assigned_at).toLocaleDateString()}
                                                            </td>
                                                            <td style={{padding:8, border:'1px solid #e5e7eb'}}>
                                                                <div style={{display:'flex', gap:8, alignItems:'center'}}>
                                                                    <button onClick={() => setSelectedStaff(staff)} className="sh-btn sh-btn--ghost">Edit</button>
                                                                    <ToggleStaffStatus
                                                                        staffId={staff.id}
                                                                        isActive={staff.is_active}
                                                                        isSelf={me && me.id === staff.id}
                                                                        onToggled={refreshData}
                                                                    />
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    ))}
                                                </tbody>
                                            </table>
                                        </div>

                    {selectedStaff && (
                                                <div style={{marginTop:16, paddingTop:12, borderTop:'1px solid #e5e7eb'}}>
                                                        <h3 className="sh-card__title" style={{fontSize:16}}>Edit Staff</h3>
                            <EditStaffForm
                                staff={selectedStaff}
                                onUpdated={async () => {
                                    await refreshData();
                                    // Keep the edit form open on success so user can see the success message
                                    // setSelectedStaff(null);
                                }}
                            />
                                                        <div style={{marginTop:8}}>
                                                            <button onClick={() => setSelectedStaff(null)} className="sh-btn sh-btn--ghost">Cancel</button>
                                                        </div>
                        </div>
                    )}
                </>
            )}
        </div>
    );
};

export default StaffList;
