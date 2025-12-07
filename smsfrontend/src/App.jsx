import { useContext, useEffect } from 'react'
import { UserContext } from './UserContext.jsx'
import {BrowserRouter, Routes, Route, Navigate} from "react-router-dom"
import Login from "./admin/pages/Login.jsx"
import Dashboard from './admin/pages/Dashboard.jsx'
import Sidebar from './components/Sidebar.jsx'
import Applications from './admin/pages/Applications.jsx'
import OpenedApp from './admin/pages/OpenedApp.jsx'
import {ToastContainer} from 'react-toastify'
import Challans from './admin/pages/Challans.jsx'
import Enrollments from './admin/pages/Enrollments.jsx'

function App() {
  const {auth, checkAuth, loading} = useContext(UserContext)

  useEffect(() => {
    checkAuth()
  }, [])

  if(loading || auth == null){
    return (
      <></>
    )
  }
  
  return (
    <>
    <ToastContainer autoClose={2000}/>
    <BrowserRouter>
      <Sidebar/>
      <Routes>
        <Route path="/" element={<Navigate to="/admin/dashboard" />} />

        <Route path="/admin/login" element={!auth ? <Login/> : <Navigate to="/admin/dashboard"/>} />

        <Route path="/admin/dashboard" element={auth ? <Dashboard /> : <Navigate to="/admin/login" />} />

        <Route path="/admin/applications" element={auth ? <Applications /> : <Navigate to="/admin/login" />} />

        <Route path="/admin/application/:id" element={auth ? <OpenedApp /> : <Navigate to="/admin/login" />} />

        <Route path="/admin/challans/:type" element={auth ? <Challans /> : <Navigate to="/admin/login" />} />

        <Route path="/admin/enrollments" element={auth ? <Enrollments /> : <Navigate to="/admin/login" />} />

      </Routes>
    </BrowserRouter>
    </>
  )
}

export default App
