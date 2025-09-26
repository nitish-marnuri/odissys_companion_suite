import React, { useEffect, useState } from "react";
import { fetchModelMetrics } from "../../api/Services/Services";
// import "../../styles/ModelDashboard.css"; // Optional for scoped css

// Uses fetchModelMetrics() to load api data
// Shoes metrics in cards
// iterates over alerts to show a breakdown
// includes a placeholder <div> for future graphs and sliders.
const ModelDashboard = () => {
    const [metrics, setMetrics] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        const loadMetrics = async () => {
            try {
                const data = await fetchModelMetrics();
                setMetrics(data);
            } catch (err) {
                setError(err.message || "Could not load model data.");
            } finally {
                setLoading(false);
            }
        };
        loadMetrics();
    }, []);

    if (loading) return <p>Loading model metrics...</p>;
    if (error) return <p>{error}</p>;

    return (
        <div className="model-dashboard">
            <h2>Predictive Model Dashboard</h2>

            <div className="metric-cards">
                <div className="metric-card">
                    <h3>Coverage</h3>
                    <p>{metrics.coverage}%</p>
                </div>

                <div className="metric-card">
                    <h3>Accuracy</h3>
                    <p>{metrics.accuracy}%</p>
                </div>

                <div className="metric-card">
                    <h3>Last Updated</h3>
                    <p>{new Date(metrics.last_updated).toLocaleString()}</p>
                </div>
            </div>

            <div className="alerts-summary">
                <h3>Alerts Breakdown</h3>
                <ul>
                    {Object.entries(metrics.alerts).map(([type, count]) => (
                        <li key={type}>
                            <strong>{type.charAt(0).toUpperCase() + type.slice(1)}:</strong> {count}
                        </li>
                    ))}
                </ul>
            </div>

            {/* 🔜 Placeholder for future charts and sensitivity sliders */}
            <div className="chart-placeholder">
                <p>[ Placeholder: Model output chart will go here ]</p>
            </div>
        </div>
    );
};

export default ModelDashboard;
