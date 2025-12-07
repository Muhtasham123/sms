import React from 'react'
import {useState, useEffect, useContext} from "react";
import { UserContext } from '../../UserContext';
import { useNavigate } from 'react-router-dom'
import axios from "axios"
import {TextField, Button} from '@mui/material';

const Login = () => {
    const [username, setUsername] = useState("")
    const [password, setPass] = useState("")
    const {setIsLoggedIn, setAuth} = useContext(UserContext)
    const navigate = useNavigate()

    const handleSubmit = async (e)=>{
        e.preventDefault()
        try {
            const res = await axios.post("http://localhost/student_management_system/auth/login.php", {username, password})
            console.log(res.data.message)
            if(res.data.success){
                setIsLoggedIn(true)
                setAuth(true)
                navigate("/admin/dashboard")
            }
        } catch (error) {
            console.log(error)
            setAuth(false)
        }
    }
  return (
    <>
    <div className='inline-block ml-[17vw] w-[83vw] h-[100vh]'>
        <div className="flex w-full h-full justify-center items-center">
            <form onSubmit={handleSubmit} className='shadow-xl p-4'>
                <div className = "p-4">
                    <TextField id="standard-basic" label="Enter username" variant="standard" value={username} onChange={(e) => { setUsername(e.target.value) }} />
                </div>
                 <div className="p-4">
                    <TextField type = "password" id="standard-basic" label="Enter password" variant="standard" value={password} onChange={(e) => { setPass(e.target.value) }} />
                </div>
                <div className="p-4 w-full">
                    <Button sx = {{width:"100%"}} type = "submit" variant="contained">
                    Submit
                    </Button>
                    
                </div>
            </form>
        </div>
    </div>
    </>
  )
}

export default Login