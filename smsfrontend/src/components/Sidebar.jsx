import React from 'react'
import { Link } from 'react-router-dom'
import axios from "axios"
import { useContext } from 'react'
import { UserContext } from '../UserContext'
import { useNavigate } from 'react-router-dom'
import { IoDocument } from "react-icons/io5";
import { MdDashboard } from "react-icons/md";
import { IoLogInSharp } from "react-icons/io5";
import { RiLogoutBoxFill } from "react-icons/ri";
import { MdOutlinePayment } from "react-icons/md";
import { Select,MenuItem, FormControl} from '@mui/material';


const Sidebar = () => {
    const {setIsLoggedIn, setAuth, auth} = useContext(UserContext)
    const navigate = useNavigate()
    const handleLogout = async()=>{
        try {
            const res = await axios.post("http://localhost/student_management_system/auth/logout.php")
            console.log(res.data.message)

            if(res.data.success){
                setIsLoggedIn(false)
                setAuth(false)
                navigate("/admin/login")
            }
        } catch (error) {
            console.log(error)
            setAuth(true)
        }
    }

  return (
      <div className='shadow-[6px_0_10px_-2px_rgba(0,0,0,0.35)] rounded-r-2xl w-[17vw] h-full fixed bg-[#efebfc] inline-block text-gray-500'>
          {!auth ? <Link to="/admin/login" className='p-2 hover:bg-white flex items-center text-lg font-bold gap-2 w-full'><IoLogInSharp />Login</Link>:<></>}

          {auth ? <button onClick={handleLogout} className='p-2 text-left hover:bg-white flex gap-2 items-center text-lg font-bold w-full cursor-pointer'><RiLogoutBoxFill />Logout</button>:<></>}

          <Link to="/admin/dashboard" className='p-2 hover:bg-white flex items-center text-lg gap-2 font-bold w-full'><MdDashboard />Dashboard</Link>

          <Link to="/admin/applications" className='p-2 hover:bg-white w-full flex items-center gap-2 text-lg font-bold'><IoDocument />Applications</Link>

          <div className="flex items-center text-lg font-bold p-2 w-full">
        <MdOutlinePayment/>
              <FormControl variant="standard" sx={{ m: 1, minWidth: 120, color:"#6B7280" }}>
            <Select
                labelId="demo-simple-select-standard-label"
                id="demo-simple-select-standard"
                value="Challans"
                sx={{             
                    fontSize: "large",          
                    fontWeight: "bolder",
                    color:"#6B7280",            
                    "& .MuiSvgIcon-root": {     
                    },
                    "&:before": {                
                        borderBottom: "2px solid #6B7280",
                    },
                    "&:after": {                  
                        borderBottom: "2px solid #6B7280"
                    },
                }}
            >
            <MenuItem value="Challans" disabled>Challans</MenuItem>
            <MenuItem component={Link} to="/admin/challans/admission" value="Admission challans">Admission challans</MenuItem>
            <MenuItem component={Link} to="/admin/challans/regular" value="Regular challans">Regular challans</MenuItem>
            </Select>
        </FormControl>

        </div>

          <Link to="/admin/enrollments" className='p-2 hover:bg-white w-full flex items-center gap-2 text-lg font-bold'><IoDocument />Enrollments</Link>
    </div>
  )
}

export default Sidebar