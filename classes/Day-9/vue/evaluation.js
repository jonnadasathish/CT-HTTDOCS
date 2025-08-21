let template = [{
		"id": "g-1",
		"group": "Exterior",
		"group_id": "exterior",
		"categories": [{
				"id": "g-1-c-1",
				"name": "Exterior Front",
				"items": [{
						"part-id": "g-1-c-1-i-1",
						"name": "Bonnet",
						"selected": "",
						"remarks": "",
						"rf_cost": 0,
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-1-i-2",
						"name": "Bonnet Support Member",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-1-i-3",
						"name": "Cross member",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-1-i-4",
						"name": "Lamp Support",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-1-i-5",
						"name": "Left Apron",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-1-i-6",
						"name": "Right Apron",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-1-i-7",
						"name": "Headlight",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Faded ( L)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Faded ( R)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Clamps Broken ( L)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "d",
								"name": "Clamps Broken ( R)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "e",
								"name": "Scratch (L)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "f",
								"name": "Scratch ( R)",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-1-i-8",
						"name": "Windshield wiper",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Wiper blade change ( L)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Wiper Blade change ( R)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Wiper arm( L)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "d",
								"name": "Wiper arm ( R)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "e",
								"name": "Wiper Motor",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-1-i-9",
						"name": "Windshield glass",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
							"id": "a",
							"name": "Replacement required",
							"type": "boolean",
							"selected": false
						}]
					},
					{
						"part-id": "g-1-c-1-i-10",
						"name": "Fog Lamp",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Repair fog lamp ( L)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Repair fog lamp ( R)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replace light ( L)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "d",
								"name": "Replace Light ( R)",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-1-i-11",
						"name": "Roof",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-1-i-12",
						"name": "Bumper",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Repair and Repaint required for Both",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Repair and Repaint required for one",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-1-i-13",
						"name": "Grill",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Repair",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Repalce",
								"type": "boolean",
								"selected": false
							}
						]
					}
				]
			},
			{
				"id": "g-1-c-2",
				"name": "Exterior Right",
				"items": [{
						"part-id": "g-1-c-2-i-1",
						"name": "Right Fender",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-2-i-2",
						"name": "Front Door",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-2-i-3",
						"name": "Rear Door",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-2-i-4",
						"name": "Rear Quarter Panel",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-2-i-5",
						"name": "Running board",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-2-i-6",
						"name": "Right A-Pillar",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-2-i-7",
						"name": "Right B-Pillar",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-2-i-8",
						"name": "Right C-Pillar",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-2-i-9",
						"name": "Side View mirror",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Repair",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Replace",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-2-i-10",
						"name": "Glass (Front)",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
							"id": "a",
							"name": "Replace",
							"type": "boolean",
							"selected": false
						}]
					},
					{
						"part-id": "g-1-c-2-i-11",
						"name": "Glass (Rear)",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Repair",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Replace",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-2-i-12",
						"name": "Alloy/Rim",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Need replacement (Front Right)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Need Replacement (Rear Right)",
								"type": "boolean",
								"selected": false
							}
						]
					}
				]
			},
			{
				"id": "g-1-c-3",
				"name": "Exterior Left",
				"items": [{
						"part-id": "g-1-c-3-i-1",
						"name": "Left Fender",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-3-i-2",
						"name": "Front Door",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-3-i-3",
						"name": "Rear Door",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-3-i-4",
						"name": "Rear Quarter Panel",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-3-i-5",
						"name": "Running board",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-3-i-6",
						"name": "Left A-Pillar",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-3-i-7",
						"name": "Left B-Pillar",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-3-i-8",
						"name": "Left C-Pillar",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-3-i-9",
						"name": "Side View mirror",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Repair",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Replace",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-3-i-10",
						"name": "Glass (Front)",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
							"id": "a",
							"name": "Replace",
							"type": "boolean",
							"selected": false
						}]
					},
					{
						"part-id": "g-1-c-3-i-11",
						"name": "Glass (Rear)",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Repair",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Replace",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-3-i-12",
						"name": "Alloy/Rim",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Need replacement (Front Right)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Need Replacement (Rear Right) ",
								"type": "boolean",
								"selected": false
							}
						]
					}
				]
			},
			{
				"id": "g-1-c-4",
				"name": "Exterior Rear",
				"items": [{
						"part-id": "g-1-c-4-i-1",
						"name": "Dicky",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [{
								"id": "a",
								"name": "Original panel , Original paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Original panel , repainted",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Replaced Panel , repainted",
								"type": "boolean",
								"selected": false
							}
						],
						"notok": [{
								"id": "a",
								"name": "Dry Dent",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Panel change & Paint",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-4-i-2",
						"name": "Rear Left Quarter Panel",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-4-i-3",
						"name": "Rear Right Quarter Panel",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-4-i-4",
						"name": "Dicky Floor",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Already Repaired",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "To be Repaired",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-4-i-5",
						"name": "Tail Light",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Change light ( L)",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Change light ( R)",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-4-i-6",
						"name": "Rear Glass wiper",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Wiper Blade change",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Wiper arm change",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "c",
								"name": "Wiper Motor",
								"type": "boolean",
								"selected": false
							}
						]
					},
					{
						"part-id": "g-1-c-4-i-7",
						"name": "Windshield glass",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
							"id": "a",
							"name": "Replacement required",
							"type": "boolean",
							"selected": false
						}]
					},
					{
						"part-id": "g-1-c-4-i-8",
						"name": "Bumper",
						"selected": "",
						"remarks": "",
						"rf_cost": "",
						"ok": [],
						"notok": [{
								"id": "a",
								"name": "Paint",
								"type": "boolean",
								"selected": false
							},
							{
								"id": "b",
								"name": "Change + Paint",
								"type": "boolean",
								"selected": false
							}
						]
					}
				]
			}
		]
	},
	{
		"id": "g-2",
		"group": "Interior",
		"group_id": "interior",
		"categories": [{
			"id": "g-2-c-1",
			"name": "Interior/Electrical",
			"items": [{
					"part-id": "g-2-c-1-i-1",
					"name": "Dashboard",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "clean",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "change",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-2-c-1-i-2",
					"name": "Seats",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "clean",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "change",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-2-c-1-i-3",
					"name": "Head Rest",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "clean",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "change",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "c",
							"name": "N/A",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-2-c-1-i-4",
					"name": "Door Trim",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "clean",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "change",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-2-c-1-i-5",
					"name": "Roof lining",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "clean",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "change",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-2-c-1-i-6",
					"name": "Ac vents/Grill",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "clean",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "change",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-2-c-1-i-7",
					"name": "Remote key fob",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
						"id": "a",
						"name": "change",
						"type": "boolean",
						"selected": false
					}]
				},
				{
					"part-id": "g-2-c-1-i-8",
					"name": "Check visually SRS/airbag",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-2-c-1-i-9",
					"name": "Steering column adjuster",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-2-c-1-i-10",
					"name": "Check front seat electric motor operation and memory",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-2-c-1-i-11",
					"name": "Heating, ventilation, air conditioning system",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-2-c-1-i-12",
					"name": "Door locks (all switches)",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-2-c-1-i-13",
					"name": "Check function of headlight washers",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-2-c-1-i-14",
					"name": "Check armrests, handles, trims and dashboards paddling for condition, damage and tears",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-2-c-1-i-15",
					"name": "Seat belts",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-2-c-1-i-16",
					"name": "Convertible top",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-2-c-1-i-17",
					"name": "Sunroof",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-2-c-1-i-18",
					"name": "Power Window",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-2-c-1-i-19",
					"name": "Instrument panel/gauges",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				}
			]
		}]
	},
	{
		"id": "g-3",
		"group": "Function & Drive train",
		"group_id": "function",
		"categories": [{
			"id": "g-3-c-1",
			"name": "Functions",
			"items": [{
					"part-id": "g-3-c-1-i-1",
					"name": "Engine oil leakage",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Tapped cover leakage",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Timing side leakage",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "c",
							"name": "Oil seal leakage",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "d",
							"name": "Chamber leakage",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "e",
							"name": "Chamber damaged",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-2",
					"name": "Coolant leakage",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Defective water pump",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Coolant bottle damaged",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "c",
							"name": "Hoose pipe leakage",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-3",
					"name": "Radiator",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Blockage",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Damage",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-4",
					"name": "Abnormal Noise",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Tappet Adjustment",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Timing Adjustment",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "c",
							"name": "Knocking ( In diesel)",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "d",
							"name": "Cranking Noise",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "e",
							"name": "Over Hauling",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-5",
					"name": "Black Smoke",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Thottle body choke",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Timing Valve issue",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-6",
					"name": "Engine Rpm Defect",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Air filter choke",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Throttle body choke",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "c",
							"name": "RPM setting required",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-7",
					"name": "Starter Motor",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Battery Replace",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Starter motor Repair",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "c",
							"name": "Starter motor replace",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-8",
					"name": "Exhaust System",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-3-c-1-i-9",
					"name": "Shocker/Strut",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Front left change",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Front Right Change",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "c",
							"name": "Rear Left change",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "d",
							"name": "Rear Right change",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "e",
							"name": "Change any two",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "f",
							"name": "Change any Three",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "g",
							"name": "Change all four",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-10",
					"name": "Rubber mounts",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Front left change",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Front Right Change",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "c",
							"name": "Rear Left change",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "d",
							"name": "Rear Right change",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "e",
							"name": "Change any two",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "f",
							"name": "Change any Three",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "g",
							"name": "Change all four",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-11",
					"name": "Suspension Arm",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Change left",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Change right",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "c",
							"name": "Change both",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-12",
					"name": "Steering Assembly",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-3-c-1-i-13",
					"name": "Brake Shoe Damage",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Any two Change",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "All four change",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-14",
					"name": "Brake Booster",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
						"id": "a",
						"name": "Damaged",
						"type": "boolean",
						"selected": false
					}]
				},
				{
					"part-id": "g-3-c-1-i-15",
					"name": "Brake Disc",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Front Left",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Front Right",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "c",
							"name": "Rear Left",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "d",
							"name": "Rear Right",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-16",
					"name": "Antilock brake system",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-3-c-1-i-17",
					"name": "Overall Breaking system",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-3-c-1-i-18",
					"name": "Acceleration performance",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-3-c-1-i-19",
					"name": "Clutch Defect",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
							"id": "a",
							"name": "Minor adjustment ( Wire change , Clutch cylinder)",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "Major ( Clutch plate, Pressure plate, release bearing,Clutch plate)",
							"type": "boolean",
							"selected": false
						}
					]
				},
				{
					"part-id": "g-3-c-1-i-20",
					"name": "Transmision / Differential Oil Leakage",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-3-c-1-i-21",
					"name": "Gear Shifting",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-3-c-1-i-22",
					"name": "Gear Box Noise",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": []
				},
				{
					"part-id": "g-3-c-1-i-23",
					"name": "AT shift quality/AT shift points No Jerks while shifting",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [{
							"id": "a",
							"name": "OK",
							"type": "boolean",
							"selected": false
						},
						{
							"id": "b",
							"name": "N/A",
							"type": "boolean",
							"selected": false
						}
					],
					"notok": []
				}
			]
		}]
	},
	{
		"id": "g-4",
		"group": "Tyres",
		"group_id": "tyres",
		"categories": [{
			"id": "g-4-c-1",
			"name": "Tyres",
			"items": [{
					"part-id": "g-4-c-1-i-1",
					"name": "LF",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
						"id": "a",
						"name": "Replacement",
						"type": "boolean",
						"selected": false
					}]
				},
				{
					"part-id": "g-4-c-1-i-2",
					"name": "RF",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
						"id": "a",
						"name": "Replacement",
						"type": "boolean",
						"selected": false
					}]
				},
				{
					"part-id": "g-4-c-1-i-3",
					"name": "LR",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
						"id": "a",
						"name": "Replacement",
						"type": "boolean",
						"selected": false
					}]
				},
				{
					"part-id": "g-4-c-1-i-4",
					"name": "RR",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
						"id": "a",
						"name": "Replacement",
						"type": "boolean",
						"selected": false
					}]
				},
				{
					"part-id": "g-4-c-1-i-5",
					"name": "Stepney",
					"selected": "",
					"remarks": "",
					"rf_cost": "",
					"ok": [],
					"notok": [{
						"id": "a",
						"name": "Replacement",
						"type": "boolean",
						"selected": false
					}]						
				}
			]
		}]
	},
	{
		"id": "g-5",
		"group": "Accidental Details",
		"group_id": "acc_details",
		"categories": [{
			"id": "g-5-c-1",
			"name": "Accidental Details",
			"items": false,
			"remarks":""
		}]
	}
];