import { createContext, useState } from "react";
import axios from "axios"

export const UserContext = createContext();

export const UserProvider = ({ children }) => {
    const [auth, setAuth] = useState(null);
    const [isLoggedin, setIsLoggedIn] = useState(false);
    const [loading, setLoading] = useState(false)
    const [isModalOpen, setIsModalOpen] = useState(false)
    const [isRejectModalOpen, setIsRejectModalOpen] = useState(false)
    const [isChallanModalOpen, setIsChallanModalOpen] = useState(false)

    const [fetchedItems, setFetchedItems] = useState([])

    axios.defaults.withCredentials = true;

    async function checkAuth(){
        try {
            setLoading(true)
            const res = await axios.get("http://localhost/student_management_system/auth/checkAuth.php")
            setAuth(res.data.success)
            console.log(res.data.message)
            setLoading(false)
        } catch (error) {
            console.log(error)
            setAuth(false)
            setLoading(false)
        }
    }

    return (
        <UserContext.Provider value={{ 
            auth, 
            setAuth, 
            checkAuth, 
            isLoggedin, 
            setIsLoggedIn, 
            loading, 
            setLoading, 
            isModalOpen, 
            setIsModalOpen,
            fetchedItems,
            setFetchedItems,
            isRejectModalOpen,
            setIsRejectModalOpen,
            isChallanModalOpen,
            setIsChallanModalOpen  
            }}>
            {children}
        </UserContext.Provider>
    );
};
