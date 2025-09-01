//---------NAvigate without Reload------------

import React, { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';

const Search = () => {
  const [id, setId] = useState("");
  const [users, setUsers] = useState([]);
  const [filtered, setFiltered] = useState([]);
  const navigate = useNavigate();

  useEffect(() => {
    fetch('https://dummyjson.com/users')
      .then(res => res.json())
      .then(json => setUsers(json.users));
  }, []);

  useEffect(() => {
    const result = users.filter(item =>
      item.id.toString().toLowerCase().includes(id.toLowerCase())
    );
    setFiltered(result);
  }, [id, users]);

  const handleClick = (userId) => {
    navigate(`/users/${userId}`); // ✅ Updates URL without reload
  };

  return (
    <div style={{ padding: '20px' }}>
      <h1>Search users by ID</h1>
      <input
        type="text"
        placeholder="Search by user ID"
        value={id}
        onChange={e => setId(e.target.value)}
        style={{ padding: '8px', width: '300px', marginBottom: '20px' }}
      />

      {filtered.length > 0 ? (
        filtered.map(item => (
          <div
            key={item.id}
            onClick={() => handleClick(item.id)}
            style={{
              border: '1px solid #ccc',
              margin: '10px',
              padding: '10px',
              cursor: 'pointer'
            }}
          >
            <h1>ID: {item.id}</h1>
            <h3>Name: {item.firstName} {item.lastName}</h3>
            <p>Email: {item.email}</p>
            <p>Age: {item.age}</p>
            {/* <img src={item.image} alt={`${item.firstName} ${item.lastName}`} /> */}
          </div>
        ))
      ) : (
        <p>No users found</p>
      )}
    </div>
  );
};

export default Search;
