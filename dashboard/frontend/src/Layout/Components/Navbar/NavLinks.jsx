import React from 'react';
import { AppShell, NavLink, ScrollArea } from '@mantine/core';
import { NavLink as RouterLink } from 'react-router-dom';
import { links } from '../../../utils/Constants/navigation';
import { getCachedUser } from '../../../api/Services/authService';

const Navlinks = () => {

  const user = getCachedUser();

  const navIcon = (icon) => {
    return React.createElement(icon);
  };

  const visibleLinks = links.filter(link => {
    if (link.adminOnly && user?.type !== 'admin') {
      return false;
    }
    return true;
  });

  const renderNavLink = (item) => (
    <NavLink
      key={item.to}
      component={RouterLink}
      to={item.to}
      label={item.label}
      description={item.description}
      rightSection={item.rightSection}
      leftSection={item.icon && navIcon(item.icon)}
    >
      {item.children?.map((child) => renderNavLink(child))}
    </NavLink>
  );

  return (
    <AppShell.Section component={ScrollArea} type='hover'>
      {visibleLinks.map(renderNavLink)}
    </AppShell.Section>
  );
};

export default Navlinks;
