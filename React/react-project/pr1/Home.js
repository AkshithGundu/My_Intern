import React from 'react';
import {Link} from 'react-router-dom';

const Home=()=>{
    return (
        <>
            <h1>Welcome to User Details</h1>
            <p>Click Below to View Users from the API</p>

            <Link to="/search">
                <button>Go to the Users</button>
            </Link>
        </>
    )
}

export default Home;
