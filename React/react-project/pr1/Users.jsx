//---------------Navigate-User-Details------------

import React, { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';

const Users = () => {
  const { id } = useParams();
  const [user, setUser] = useState(null);

  useEffect(() => {
    fetch(`https://dummyjson.com/users/${id}`)
      .then(res => res.json())
      .then(json => setUser(json));
  }, [id]);

  if (!user) return <p>Loading user details...</p>;

  return (
    <div style={{ padding: '20px' }}>
      <h1>User Details</h1>
      <h2>ID: {user.id}</h2>
      <h3>Name: {user.firstName} {user.lastName}</h3>
      <h3>Email: {user.email}</h3>
      <h3>Age: {user.age}</h3>
      {/* <img src={user.image} alt={`${user.firstName} ${user.lastName}`} /> */}
    </div>
  );
};

export default Users;
