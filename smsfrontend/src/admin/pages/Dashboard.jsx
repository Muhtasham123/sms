import React from 'react'
import { useState, useEffect, useContext } from "react";
import { UserContext } from '../../UserContext';
import { BarChart, Bar, XAxis, YAxis, CartesianGrid
  , Legend, Tooltip, Pie, PieChart, Cell, AreaChart, Area
} from 'recharts';
import {Paper} from "@mui/material"
import { MdDashboard } from "react-icons/md";
import Header from '../../components/Header';


const Dashboard = () => {
  const {checkAuth} = useContext(UserContext)
  const deptData = [
    {
      department:"SE",
      students:240
    },
    {
      department: "ME",
      students: 40
    },
    {
      department: "EE",
      students: 65
    },
    {
      department: "CS",
      students: 430
    },
    {
      department: "Business",
      students: 130
    },
    {
      department: "Arts",
      students: 250
    },
    {
      department: "Literature",
      students: 360
    },
    {
      department: "Medical",
      students: 375
    },
  ]

  const pieData = [
    {name:"Undergraduate", value:70},
    {name:"Graduate", value:30}
  ]

  const lineData = [
    {year:"2010", enrollments:1050},
    { year: "2011", enrollments: 1070 },
    { year: "2012", enrollments: 1100 },
    {year:"2013", enrollments:1300},
    { year: "2014", enrollments: 1200 },
    { year: "2015", enrollments: 1473 }
  ]

  return (
    <div className="bg-[#fafafa]">
    
      <div className='inline-block ml-[17vw] w-[83vw] h-min-[100vh] p-4 pt-0 overflow-x-hidden'>
        <Header text="Dashboard" icon={<MdDashboard className="text-3xl" />} />
      <div className = "w-full flex gap-8 min-h-[50vh]">
        <Paper elevation={4} sx={{width:"50%", borderRadius:"20px", padding:"4px", height:"100%"}}>
          <h1 className="text-center font-bolder text-2xl w-full mb-4 text-gray-500">Students in a Department</h1>
          <BarChart
            style={{ width: '100%', height: '100%', aspectRatio: 1.618 }}
            responsive
            data={deptData}
          >

            <CartesianGrid strokeDasharray="3 3" />
            <XAxis dataKey="department" />
            <YAxis width="auto" />
            <Tooltip />
            <Legend />
            <Bar dataKey="students" fill="blue" />
          </BarChart>
        </Paper>

        <Paper elevation={4} sx={{ width: "50%", borderRadius: "20px", padding: "4px", height:"100%" }}>
          <h1 className="text-center font-bolder text-2xl w-full mb-4 text-gray-500">Grad to Undergrad Students Ratio</h1>
          <PieChart style={{ width: '100%', height: '100%', aspectRatio: 1.628 }} responsive>
            <Pie
              dataKey="value"
              startAngle={0}
              endAngle={360}
              data={pieData}
              cx="50%"
              cy="50%"
              outerRadius={120}
              label
              isAnimationActive={true}
            >
              <Cell fill="#00C49F"/>
              <Cell fill="#FFBB28" />
            </Pie>
            <Tooltip />
            <Legend />
          </PieChart>
        </Paper>
      </div>

      <div className = "flex w-full min-h-[50vh] mt-4">
        <Paper elevation={4} sx={{ width: "100%", height: "100%", borderRadius: "20px", padding: "4px", height:"100%"}}>
          <h1 className="text-center font-bolder text-2xl w-full mb-4 text-gray-500">Number of Enrollments Over Years</h1>
          <AreaChart
            style={{ width: '100%', height:"50vh", aspectRatio: 1.618 }}
            responsive
            data={lineData}
          >
            <CartesianGrid strokeDasharray="3 3" />
            <XAxis dataKey="year" />
            <YAxis width="auto" />
            <Tooltip />
            <Legend/>
            <Area type="monotone" dataKey="enrollments" stroke="#8884d8" fill="#8884d8" />
          </AreaChart>
        </Paper>
      </div>
    </div>
    </div>
  )
}

export default Dashboard