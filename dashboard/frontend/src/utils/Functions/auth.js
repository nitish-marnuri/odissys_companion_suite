
export const isAuthenticated = () => {
  const token = localStorage.getItem('token');
  return !!token; // or do proper JWT check
};


export const getPasswordStrength = (password) => {
  let multiplier = password.length > 7 ? 0 : 1;
  if (/[A-Z]/.test(password)) multiplier += 1;
  if (/[0-9]/.test(password)) multiplier += 1;
  if (/[!@#$%^&*]/.test(password)) multiplier += 1;
  if (password.length >= 8) multiplier += 1;

  return (multiplier / 4) * 100;
};

export const passwordStrengthColor = (strength) => {
  if (strength === 100) return 'teal';

  if (strength >= 50) return 'yellow';
  return 'red';
};