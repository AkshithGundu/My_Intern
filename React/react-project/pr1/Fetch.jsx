import React, { useEffect, useState } from 'react';

const Fetch = () => {
  const [data, setData] = useState([]);

  useEffect(() => {
    fetch('https://dummyjson.com/users')
      .then((res) => res.json())
      .then((json) => setData(json.users)) 
      // .catch((err) => console.error('Error fetching data:', err));
  }, []); 

  return (
    <div>
      {data.map((item) => (
        <div key={item.id}>
          <h1>ID: {item.id}</h1>
          <h3> Name: {item.firstName} {item.lastName}</h3>
          <h3>Age: {item.age}</h3>

          {/* <img src={item.image}></img> */}
          {/* Last Name: <h3>{item.lastName}</h3> */}
        </div>
      ))}
    </div>
  );
};

export default Fetch;
