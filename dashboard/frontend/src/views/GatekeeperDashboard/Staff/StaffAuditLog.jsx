import React, { useEffect, useState } from "react";
import { getAuditLog } from "../../../api/GatekeeperDashboard/staff";
import '../../StaffHub/staff-hub.css';

const StaffAuditLog = () => {
    const [logs, setLogs] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        const fetchLogs = async () => {
            try {
                const response = await getAuditLog();
                setLogs(response.data);
            } catch (err) {
                setError(err.message || "Failed to load audit log.");
            } finally {
                setLoading(false);
            }
        };

        fetchLogs();
    }, []);

        if (loading) return <div className="sh-card"><div className="sh-card__meta">Loading audit log…</div></div>;
        if (error) return <div className="sh-card"><div className="sh-error">{error}</div></div>;

    return (
                <div className="sh-card" style={{marginTop:16}}>
                        <h2 className="sh-card__title">Staff Audit Log</h2>

            {logs.length === 0 ? (
                                <p className="sh-empty">No audit log entries found.</p>
            ) : (
                                <div style={{overflowX:'auto'}}>
                                    <table style={{width:'100%', borderCollapse:'collapse', fontSize:14}}>
                                        <thead>
                                            <tr style={{background:'#f3f4f6', textAlign:'left'}}>
                                                <th style={{padding:8, border:'1px solid #e5e7eb'}}>Action</th>
                                                <th style={{padding:8, border:'1px solid #e5e7eb'}}>Staff</th>
                                                <th style={{padding:8, border:'1px solid #e5e7eb'}}>Performed By</th>
                                                <th style={{padding:8, border:'1px solid #e5e7eb'}}>Timestamp</th>
                                                <th style={{padding:8, border:'1px solid #e5e7eb'}}>Notes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            {logs.map((log) => (
                                                <tr key={log.id}>
                                                    <td style={{padding:8, border:'1px solid #e5e7eb'}}>{log.action}</td>
                                                    <td style={{padding:8, border:'1px solid #e5e7eb'}}>{log.staff}</td>
                                                    <td style={{padding:8, border:'1px solid #e5e7eb'}}>
                                                        {log.performed_by.first_name} {log.performed_by.last_name} ({log.performed_by.email})
                                                    </td>
                                                    <td style={{padding:8, border:'1px solid #e5e7eb'}}>{new Date(log.timestamp).toLocaleString()}</td>
                                                    <td style={{padding:8, border:'1px solid #e5e7eb'}}>{log.notes || '-'}</td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
            )}
        </div>
    );
};

export default StaffAuditLog;
