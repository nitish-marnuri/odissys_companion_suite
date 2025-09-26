import React, { useEffect, useState } from "react";
import { getSchoolOverview } from "../../../api/GatekeeperDashboard/overview";

const SchoolOverview = () => {
    const [school, setSchool] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        const fetchSchool = async () => {
            try {
                const response = await getSchoolOverview();
                setSchool(response.data);
            } catch (err) {
                setError(
                    err.response?.data?.detail || "Failed to load school data."
                );
            } finally {
                setLoading(false);
            }
        };

        fetchSchool();
    }, []);

    if (loading) return <p>Loading school details...</p>;
    if (error) return <p className="text-red-600">{error}</p>;

    return (
        <div className="p-4 bg-white shadow rounded-md max-w-xl">
            <h2 className="text-xl font-semibold mb-4">School Overview</h2>

            <div className="space-y-2">
                <p>
                    <strong>Name:</strong> {school.name}
                </p>
                <p>
                    <strong>Address:</strong> {school.address || "Not provided"}
                </p>
                <p>
                    <strong>Postcode:</strong> {school.postcode || "N/A"}
                </p>
                <p>
                    <strong>Gatekeeper:</strong>{" "}
                    {school.gatekeeper?.first_name} {school.gatekeeper?.last_name} (
                    {school.gatekeeper?.email})
                </p>
                <p className="text-sm text-gray-500">
                    Last updated: {new Date(school.updated_at).toLocaleString()}
                </p>
            </div>
        </div>
    );
};

export default SchoolOverview;
