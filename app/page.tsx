"use client"

import { useState, useEffect } from "react"
import { Search, Menu, User, BookOpen, Star, Play, X } from "lucide-react"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Card, CardContent } from "@/components/ui/card"
import { Badge } from "@/components/ui/badge"

// Mock data - replace with actual API calls
const banners = [
  { id: 1, image: "/modern-course-banner.jpg", title: "Featured Course" },
  { id: 2, image: "/programming-course-banner.png", title: "Programming Mastery" },
]

const latestCourses = [
  {
    id: 1,
    title: "Advanced React Development",
    image: "/react-course-thumbnail.jpg",
    price: 2999,
    mrp: 4999,
    rating: 4.8,
    students: 1250,
  },
  {
    id: 2,
    title: "Full Stack JavaScript",
    image: "/javascript-course-thumbnail.png",
    price: 3499,
    mrp: 5999,
    rating: 4.9,
    students: 2100,
  },
  {
    id: 3,
    title: "UI/UX Design Masterclass",
    image: "/design-course-thumbnail.jpg",
    price: 2499,
    mrp: 3999,
    rating: 4.7,
    students: 890,
  },
]

const topCourses = [
  {
    id: 4,
    title: "Python for Data Science",
    image: "/python-data-science-course.png",
    price: 2799,
    mrp: 4499,
    rating: 4.8,
    students: 3200,
  },
  {
    id: 5,
    title: "Digital Marketing Pro",
    image: "/digital-marketing-course.png",
    price: 1999,
    mrp: 2999,
    rating: 4.6,
    students: 1800,
  },
  {
    id: 6,
    title: "Machine Learning Basics",
    image: "/machine-learning-course.png",
    price: 3999,
    mrp: 6999,
    rating: 4.9,
    students: 950,
  },
  {
    id: 7,
    title: "Mobile App Development",
    image: "/mobile-app-development.png",
    price: 3299,
    mrp: 4999,
    rating: 4.7,
    students: 1400,
  },
]

export default function HomePage() {
  const [sidebarOpen, setSidebarOpen] = useState(false)
  const [currentBanner, setCurrentBanner] = useState(0)
  const [isLoggedIn, setIsLoggedIn] = useState(false) // Mock login state

  // Auto-slide banners
  useEffect(() => {
    if (banners.length > 1) {
      const interval = setInterval(() => {
        setCurrentBanner((prev) => (prev + 1) % banners.length)
      }, 5000)
      return () => clearInterval(interval)
    }
  }, [])

  const formatPrice = (price: number) => `₹${price.toLocaleString()}`

  const getDiscountPercentage = (mrp: number, price: number) => {
    if (mrp <= price) return 0
    return Math.round(((mrp - price) / mrp) * 100)
  }

  return (
    <div className="min-h-screen">
      {/* Header */}
      <header className="glass sticky top-0 z-50 border-b border-white/20">
        <div className="flex items-center justify-between px-4 py-4">
          <Button
            variant="ghost"
            size="icon"
            onClick={() => setSidebarOpen(true)}
            className="text-foreground hover:bg-white/20"
          >
            <Menu className="h-5 w-5" />
          </Button>
          <h1 className="text-lg font-bold text-foreground drop-shadow-lg">LuxeCart</h1>
          <Button variant="ghost" size="icon" className="text-foreground hover:bg-white/20">
            <User className="h-5 w-5" />
          </Button>
        </div>
      </header>

      {/* Sidebar Overlay */}
      {sidebarOpen && (
        <div className="fixed inset-0 bg-black/50 z-40 backdrop-blur-sm" onClick={() => setSidebarOpen(false)} />
      )}

      {/* Sidebar */}
      <div
        className={`fixed left-0 top-0 h-full w-80 glass z-50 transform transition-transform duration-300 border-r border-white/20 ${
          sidebarOpen ? "translate-x-0" : "-translate-x-full"
        }`}
      >
        <div className="p-6 bg-gradient-to-r from-primary/30 to-accent/30 border-b border-white/20">
          <div className="flex items-center justify-between">
            <h2 className="text-lg font-bold text-foreground drop-shadow-lg">LuxeCart</h2>
            <Button
              variant="ghost"
              size="icon"
              onClick={() => setSidebarOpen(false)}
              className="text-foreground hover:bg-white/20"
            >
              <X className="h-5 w-5" />
            </Button>
          </div>
          {isLoggedIn && (
            <div className="mt-4 p-4 rounded-xl bg-white/10 backdrop-blur-sm">
              <p className="font-semibold text-foreground">John Doe</p>
              <p className="text-sm text-muted-foreground">john@example.com</p>
            </div>
          )}
        </div>

        <nav className="p-4">
          <ul className="space-y-3">
            <li>
              <a
                href="#"
                className="flex items-center py-3 px-4 rounded-xl text-foreground hover:bg-white/20 transition-all duration-300 hover:translate-x-2"
              >
                <BookOpen className="mr-3 h-5 w-5 text-primary" />
                Home
              </a>
            </li>
            <li>
              <a
                href="#"
                className="flex items-center py-3 px-4 rounded-xl text-foreground hover:bg-white/20 transition-all duration-300 hover:translate-x-2"
              >
                <BookOpen className="mr-3 h-5 w-5 text-primary" />
                All Courses
              </a>
            </li>
            {isLoggedIn && (
              <>
                <li>
                  <a
                    href="#"
                    className="flex items-center py-3 px-4 rounded-xl text-foreground hover:bg-white/20 transition-all duration-300 hover:translate-x-2"
                  >
                    <Play className="mr-3 h-5 w-5 text-primary" />
                    My Courses
                  </a>
                </li>
                <li>
                  <a
                    href="#"
                    className="flex items-center py-3 px-4 rounded-xl text-foreground hover:bg-white/20 transition-all duration-300 hover:translate-x-2"
                  >
                    <User className="mr-3 h-5 w-5 text-primary" />
                    Profile
                  </a>
                </li>
              </>
            )}
          </ul>
        </nav>
      </div>

      {/* Search Bar */}
      <div className="p-4">
        <div className="relative">
          <Input
            type="text"
            placeholder="Search courses..."
            className="w-full pl-12 glass border-white/20 text-foreground placeholder:text-muted-foreground focus:border-primary/40 focus:bg-white/20 transition-all duration-300"
          />
          <Search className="absolute left-4 top-1/2 transform -translate-y-1/2 h-5 w-5 text-primary" />
        </div>
      </div>

      {/* Banner Slider */}
      {banners.length > 0 && (
        <div className="px-4 mb-6">
          <div className="relative overflow-hidden rounded-2xl card-3d" style={{ aspectRatio: "16/9" }}>
            <div
              className="flex transition-transform duration-500"
              style={{ transform: `translateX(-${currentBanner * 100}%)` }}
            >
              {banners.map((banner) => (
                <div key={banner.id} className="w-full flex-shrink-0">
                  <img
                    src={banner.image || "/placeholder.svg"}
                    alt={banner.title}
                    className="w-full h-full object-cover"
                  />
                </div>
              ))}
            </div>

            {/* Slider indicators */}
            {banners.length > 1 && (
              <div className="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2">
                {banners.map((_, index) => (
                  <button
                    key={index}
                    onClick={() => setCurrentBanner(index)}
                    className={`w-3 h-3 rounded-full transition-all glow-purple ${
                      index === currentBanner ? "bg-white" : "bg-white/50"
                    }`}
                  />
                ))}
              </div>
            )}
          </div>
        </div>
      )}

      {/* Latest Courses */}
      {latestCourses.length > 0 && (
        <div className="px-4 mb-6">
          <h2 className="text-2xl font-bold text-foreground mb-6 drop-shadow-lg">Latest Courses</h2>
          <div className="flex space-x-4 overflow-x-auto pb-2">
            {latestCourses.map((course) => (
              <Card key={course.id} className="flex-shrink-0 w-64 card-3d border-white/20 overflow-hidden">
                <div className="aspect-video bg-gradient-to-br from-primary/20 to-accent/20 overflow-hidden">
                  <img
                    src={course.image || "/placeholder.svg"}
                    alt={course.title}
                    className="w-full h-full object-cover hover:scale-110 transition-transform duration-300"
                  />
                </div>
                <CardContent className="p-4">
                  <h3 className="font-semibold text-foreground mb-3 line-clamp-2">{course.title}</h3>
                  <div className="flex items-center justify-between mb-2">
                    <div className="flex items-center space-x-2">
                      <span className="text-lg font-bold text-primary">{formatPrice(course.price)}</span>
                      {course.mrp > course.price && (
                        <span className="text-sm text-muted-foreground line-through">{formatPrice(course.mrp)}</span>
                      )}
                    </div>
                    {getDiscountPercentage(course.mrp, course.price) > 0 && (
                      <Badge variant="secondary" className="bg-green-500/20 text-green-700 border-green-400/30">
                        {getDiscountPercentage(course.mrp, course.price)}% OFF
                      </Badge>
                    )}
                  </div>
                  <div className="flex items-center justify-between text-sm text-muted-foreground">
                    <div className="flex items-center">
                      <Star className="h-4 w-4 fill-yellow-400 text-yellow-400 mr-1" />
                      {course.rating}
                    </div>
                    <span>{course.students.toLocaleString()} students</span>
                  </div>
                </CardContent>
              </Card>
            ))}
          </div>
        </div>
      )}

      {/* Top Courses */}
      {topCourses.length > 0 && (
        <div className="px-4 mb-20">
          <h2 className="text-2xl font-bold text-foreground mb-6 drop-shadow-lg">Top Courses</h2>
          <div className="grid grid-cols-2 gap-4">
            {topCourses.map((course) => (
              <Card key={course.id} className="card-3d border-white/20 overflow-hidden">
                <div className="aspect-video bg-gradient-to-br from-primary/20 to-accent/20 overflow-hidden">
                  <img
                    src={course.image || "/placeholder.svg"}
                    alt={course.title}
                    className="w-full h-full object-cover hover:scale-110 transition-transform duration-300"
                  />
                </div>
                <CardContent className="p-3">
                  <h3 className="font-semibold text-foreground mb-2 text-sm line-clamp-2">{course.title}</h3>
                  <div className="flex items-center justify-between mb-1">
                    <div className="flex items-center space-x-1">
                      <span className="text-sm font-bold text-primary">{formatPrice(course.price)}</span>
                      {course.mrp > course.price && (
                        <span className="text-xs text-muted-foreground line-through">{formatPrice(course.mrp)}</span>
                      )}
                    </div>
                    {getDiscountPercentage(course.mrp, course.price) > 0 && (
                      <Badge variant="secondary" className="text-xs bg-green-500/20 text-green-700 border-green-400/30">
                        {getDiscountPercentage(course.mrp, course.price)}% OFF
                      </Badge>
                    )}
                  </div>
                  <div className="flex items-center justify-between text-xs text-muted-foreground">
                    <div className="flex items-center">
                      <Star className="h-3 w-3 fill-yellow-400 text-yellow-400 mr-1" />
                      {course.rating}
                    </div>
                    <span>{course.students.toLocaleString()}</span>
                  </div>
                </CardContent>
              </Card>
            ))}
          </div>
        </div>
      )}
    </div>
  )
}
