import notFound from './assets/404 Error-pana.svg';
import serverError from './assets/500 Internal Server Error-pana.svg';
import forbidden from './assets/403 Error Forbidden-pana.svg';

export const errorPageInfo = {
  404: {
    title: 'Nothing to see here',
    text: '  Page you are trying to open does not exist. You may have mistyped the address, or the page has been moved to another URL. If you think this is an error contact support.',
    image: notFound,
  },
  403: {
    title: 'Access Denied',
    text: 'You do not have permission to view this page. Please check your account privileges or contact the administrator if you believe this is a mistake.',
    image: forbidden,
  },
  500: {
    title: 'Something went wrong',
    text: 'An unexpected server error occurred. Please try refreshing the page or come back later. If the problem persists, contact support.',
    image: serverError,
  },
};
