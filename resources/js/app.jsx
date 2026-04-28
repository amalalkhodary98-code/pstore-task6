import React from 'react';
import { createRoot } from 'react-dom/client';
import CreateAccountForm from '../components/CreateAccountForm';

const container = document.getElementById('app');
const root = createRoot(container);

root.render(<CreateAccountForm />);
