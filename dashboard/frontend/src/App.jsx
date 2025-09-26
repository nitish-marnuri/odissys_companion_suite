import { createBrowserRouter, RouterProvider } from "react-router-dom";
import { routes } from './Routes/routes'

import { MantineProvider } from "@mantine/core";
import theme from './theme'
import { Notifications } from "@mantine/notifications";
import { ModalsProvider } from '@mantine/modals';


const router = createBrowserRouter(routes);

const App = () => {
  return (
    <MantineProvider theme={theme} defaultColorScheme={'light'}>
      <ModalsProvider>
        <Notifications position='top-right' />
        <RouterProvider router={router} />
      </ModalsProvider>
    </MantineProvider>
  ); 

}

export default App;