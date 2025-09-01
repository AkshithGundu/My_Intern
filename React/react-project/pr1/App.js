//----------------SPA-App-Routing-----------------------

import React from 'react';
// Importing routing components from react-router-dom


// Importing other components used in routing
import { BrowserRouter as Router, Routes, Route, Link } from 'react-router-dom';
import Fetch from './pr1/Fetch';
import Home from './pr1/Home';
import Search from './pr1/Search';
import Users from './pr1/Users';

function App() {
  return (
    
    // Router wraps the entire app to enable routing
    <Router>
      {/* Navigation bar with links to different routes */}
      <nav style={{ padding: '10px', background: '#f0f0f0' }}>
        <Link to="/" style={{ marginRight: '10px' }}>Home</Link>
        <Link to="/users" style={{ marginRight: '10px' }}>Users</Link>
        <Link to="/search" style={{ marginRight: '10px' }}>Search</Link>
      </nav>

      <Routes>
        <Route path="/" element={<Home />} />
        <Route path="/users" element={<Fetch />} />
        {/* <Route path="/search" element={<Search />} /> */}
        <Route path="/users/:id" element={<Users />} />
      </Routes>
    </Router>
  );
}

export default App;
