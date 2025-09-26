import { useRouteError, isRouteErrorResponse } from 'react-router-dom';
import ErrorPage from '../views/Error/ErrorPage';
import { errorPageInfo } from '../views/Error/ErrorPagesInfo';

export default function AdminErrorBoundary() {
  const error = useRouteError();

  if (isRouteErrorResponse(error) && error.status === 403) {
    return <ErrorPage {...errorPageInfo[403]} />;
  }

  throw error;
}
