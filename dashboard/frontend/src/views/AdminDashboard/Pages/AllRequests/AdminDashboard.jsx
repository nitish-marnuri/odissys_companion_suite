import { useEffect, useState } from 'react';
// import mockRegistrations from "./mockData";
import './AdminDashboard.css';
import { getOnboardingRequests } from '../../../../api/Services/schoolService';
// import { endpoints } from "../../api/endpoints";


function AdminDashboard() {
  const [registrations, setRegistrations] = useState([]);
  const [loading, setLoading] = useState(true);

  // Fetch data from backend API
  useEffect(() => {
    const fetchRegistrations = async () => {
      try {
        const response = await getOnboardingRequests();
        // If your apiRequest returns { data } pattern, handle accordingly
        setRegistrations(response?.results || response || []);
        console.log('api response');
      } catch (error) {
        console.error('Failed to fetch registrations:', error);
      } finally {
        setLoading(false);
      }
    };

    fetchRegistrations();
  }, []);

  const handleApprove = (id) => {
    setRegistrations((prev) =>
      prev.map((r) => {
        if (r.id === id && r.status !== 'approved') {
          window.alert(`${r.name} has been approved.`);
          return { ...r, status: 'approved' };
        }
        return r;
      })
    );
  };

  const handleReject = (id) => {
    setRegistrations((prev) =>
      prev.map((r) => {
        if (r.id === id && r.status !== 'rejected') {
          window.alert(`${r.name} has been rejected.`);
          return { ...r, status: 'rejected' };
        }
        return r;
      })
    );
  };

  const handleRequestChanges = (id) => {
    setRegistrations((prev) =>
      prev.map((r) => {
        if (r.id === id && r.status !== 'request-changes') {
          window.alert(`Changes requested for ${r.name}.`);
          return { ...r, status: 'request-changes' };
        }
        return r;
      })
    );
  };

  if (loading) {
    return <h2 style={{ textAlign: 'center' }}>Loading registrations...</h2>;
  }

  return (
    <div>
      <h1 style={{ textAlign: 'center' }}>
        Admin Dashboard – Pending School Registrations
      </h1>

      <div>
        <table className='admin-table'>
          <thead>
            <tr>
              <th>School Name</th>
              <th>Address</th>
              <th>Postcode</th>
              <th>Sector</th>
              <th>Applicant Name</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            {registrations.map((school) => (
              <tr key={school.id}>
                <td>{school.name}</td>
                <td>{school.address}</td>
                <td>{school.postcode}</td>
                <td>{school.sector || '—'}</td>
                <td>{school.applicantName}</td>
                <td>
                  <span>{school.status.replace('_', ' ')}</span>
                </td>
                <td>
                  <button
                    onClick={() => handleApprove(school.id)}
                    className='approve'
                    disabled={school.status === 'approved'}
                  >
                    Approve
                  </button>
                  <button
                    onClick={() => handleReject(school.id)}
                    className='reject'
                    disabled={school.status === 'rejected'}
                  >
                    Reject
                  </button>
                  <button
                    onClick={() => handleRequestChanges(school.id)}
                    className='request-changes'
                    disabled={school.status === 'request-changes'}
                  >
                    Request Changes
                  </button>
                </td>
              </tr>
            ))}
            {registrations.length === 0 && (
              <tr>
                <td colSpan='6'>No registration requests found.</td>
              </tr>
            )}
          </tbody>
        </table>
      </div>
    </div>
  );
}

export default AdminDashboard;
